<?php

namespace App\Services;

use App\Jobs\ScoreExamJob;
use App\Models\{ExamSession, ExamQuestion, Round, Participant, Question, Option, Answer};
use App\Services\ScoreCalculatorService;
use Illuminate\Support\{Str, Collection};
use Illuminate\Support\Facades\DB;

class ExamService
{
    /**
     * Mulai sesi ujian untuk peserta di babak tertentu.
     */
    public function startExam(Participant $participant, Round $round): ExamSession
    {
        // Cek apakah sudah ada sesi
        $existing = ExamSession::where('participant_id', $participant->id)
            ->where('round_id', $round->id)
            ->first();

        if ($existing && $existing->isSubmitted()) {
            throw new \Exception('Anda sudah menyelesaikan ujian ini.');
        }

        if ($existing && $existing->status === 'ongoing') {
            return $existing; // Resume sesi
        }

        // Cek waktu
        if (!$round->isOpen()) {
            throw new \Exception('Babak ujian belum dibuka atau sudah ditutup.');
        }

        return DB::transaction(function () use ($participant, $round) {
            // Buat session
            $session = ExamSession::create([
                'participant_id' => $participant->id,
                'round_id'       => $round->id,
                'token'          => Str::random(64),
                'started_at'     => now(),
                'status'         => 'ongoing',
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            // Ambil soal dari bank yang terhubung
            $questions = $this->getRandomizedQuestions($round);

            // Bulk insert exam_questions (1 query, bukan N queries)
            $examQuestionsData = [];
            foreach ($questions as $order => $question) {
                $shuffledOptions = null;
                if ($question->isMultipleChoice() && $round->randomize_options) {
                    $shuffledOptions = $question->options->pluck('id')->shuffle()->values()->toArray();
                } elseif ($question->isMultipleChoice()) {
                    $shuffledOptions = $question->options->pluck('id')->toArray();
                }

                $examQuestionsData[] = [
                    'session_id'       => $session->id,
                    'question_id'      => $question->id,
                    'display_order'    => $order + 1,
                    'shuffled_options' => $shuffledOptions ? json_encode($shuffledOptions) : null,
                ];
            }

            if (!empty($examQuestionsData)) {
                DB::table('exam_questions')->insert($examQuestionsData);
            }

            $session->update(['unanswered_count' => count($questions)]);

            return $session;
        });
    }

    /**
     * Ambil soal acak dari bank soal yang terhubung ke babak.
     */
    private function getRandomizedQuestions(Round $round): Collection
    {
        $questions = collect();

        foreach ($round->questionBanks as $bank) {
            $count = $bank->pivot->question_count;
            $bankQuestions = $bank->questions()->with('options')->inRandomOrder()->limit($count)->get();
            $questions = $questions->merge($bankQuestions);
        }

        if ($round->randomize_questions) {
            $questions = $questions->shuffle();
        }

        return $questions->take($round->max_questions);
    }

    /**
     * ════════════════════════════════════════════════
     * BULK SAVE — endpoint /sync
     * Semua jawaban disimpan dalam 1 DB upsert query.
     * Jauh lebih efisien dari saveAnswer() per-klik.
     * ════════════════════════════════════════════════
     */
    public function bulkSaveAnswers(ExamSession $session, array $answers): int
    {
        if (empty($answers)) return 0;

        $now = now();

        // Preload semua soal & opsi (2 query total, bukan N×2)
        $questionIds = array_values(array_filter(array_column($answers, 'question_id')));
        $optionIds   = array_values(array_filter(array_column($answers, 'option_id')));

        $questions = Question::whereIn('id', $questionIds)->with('options')->get()->keyBy('id');
        $options   = $optionIds
            ? Option::whereIn('id', $optionIds)->get()->keyBy('id')
            : collect();

        $upsertData = [];

        foreach ($answers as $ans) {
            $qId = $ans['question_id'] ?? null;
            if (!$qId || !$questions->has($qId)) continue;

            $question = $questions->get($qId);

            $row = [
                'session_id'         => $session->id,
                'question_id'        => $qId,
                'answered_at'        => $now,
                'selected_option_id' => null,
                'is_correct'         => null,
                'score'              => 0,
                'essay_answer'       => null,
                'essay_status'       => 'pending',
                'created_at'         => $now,
                'updated_at'         => $now,
            ];

            if ($question->isMultipleChoice() && !empty($ans['option_id'])) {
                $opt = $options->get($ans['option_id']);
                if ($opt) {
                    $row['selected_option_id'] = $opt->id;
                    $row['is_correct']          = $opt->is_correct;
                    $row['score']               = $opt->is_correct
                        ? $question->score
                        : -$question->negative_score;
                }
            } elseif ($question->isEssay()) {
                // Simpan esai meskipun kosong supaya muncul di halaman grading
                $row['essay_answer'] = $ans['essay_answer'] ?? null;
                $row['essay_status'] = 'pending';
            }
            // Untuk PG tanpa jawaban: biarkan row default (selected_option_id=null, score=0)

            $upsertData[] = $row;
        }

        if (empty($upsertData)) return 0;

        // 1 query untuk seluruh jawaban
        DB::table('answers')->upsert(
            $upsertData,
            ['session_id', 'question_id'],
            ['selected_option_id', 'is_correct', 'score', 'essay_answer', 'essay_status', 'answered_at', 'updated_at']
        );

        return count($upsertData);
    }

    /**
     * Simpan 1 jawaban individual (fallback / essay debounce).
     */
    public function saveAnswer(ExamSession $session, int $questionId, ?int $optionId = null, ?string $essayAnswer = null): Answer
    {
        $question = Question::findOrFail($questionId);

        $data = ['answered_at' => now()];

        if ($question->isMultipleChoice() && $optionId) {
            $option = Option::findOrFail($optionId);
            $data['selected_option_id'] = $optionId;
            $data['is_correct']         = $option->is_correct;
            $data['score']              = $option->is_correct ? $question->score : -$question->negative_score;
        } elseif ($question->isEssay()) {
            $data['essay_answer'] = $essayAnswer;
            $data['essay_status'] = 'pending';
        }

        return Answer::updateOrCreate(
            ['session_id' => $session->id, 'question_id' => $questionId],
            $data
        );
    }

    /**
     * ════════════════════════════════════════════════
     * SUBMIT — Skor dihitung LANGSUNG saat submit.
     * Tidak menunggu cron/queue supaya nilai instan.
     * ScoreExamJob tetap di-dispatch sebagai backup.
     * ════════════════════════════════════════════════
     */
    public function submitExam(ExamSession $session, bool $autoSubmit = false): ExamSession
    {
        if ($session->isSubmitted()) {
            return $session;
        }

        // Tandai submitted dulu
        $session->update([
            'submitted_at' => now(),
            'status'       => $autoSubmit ? 'auto_submitted' : 'submitted',
            'result_status'=> 'pg_scored',
        ]);

        // Hitung skor LANGSUNG (synchronous) — tidak perlu cron/queue
        try {
            $scoreCalculator = new ScoreCalculatorService();
            $scores = $scoreCalculator->calculatePGScore($session);

            $hasEssay = $session->examQuestions()
                ->whereHas('question', fn($q) => $q->where('type', 'essay'))
                ->exists();

            $session->update([
                'score_pg'           => $scores['score_pg'],
                'score_essay'        => 0,
                'total_score'        => $scores['score_pg'],
                'correct_count'      => $scores['correct_count'],
                'wrong_count'        => $scores['wrong_count'],
                'unanswered_count'   => $scores['unanswered_count'],
                'result_status'      => $hasEssay ? 'essay_pending' : 'final',
                'result_published_at'=> $hasEssay ? null : now(),
            ]);
        } catch (\Throwable $e) {
            // Jika gagal sinkron, fallback ke queue job
            \Illuminate\Support\Facades\Log::error('Sync scoring gagal, dispatch job: ' . $e->getMessage());
            ScoreExamJob::dispatch($session->id);
        }

        return $session->fresh();
    }
}
