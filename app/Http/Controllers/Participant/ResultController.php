<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\{ExamSession, Certificate};
use App\Services\ScoreCalculatorService;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function show(ExamSession $session)
    {
        if ($session->participant->user_id !== auth()->id()) {
            abort(403);
        }

        // ════════════════════════════════════════════════
        // LAZY SCORING FALLBACK
        // Jalankan jika skor masih null ATAU 0 (race
        // condition saat sync & submit bersamaan).
        // Idempotent karena dicek jawaban terlebih dulu.
        // ════════════════════════════════════════════════
        $needsRescore = $session->isSubmitted()
            && in_array($session->result_status, ['pg_scored', 'final', 'essay_pending'])
            && (float) $session->total_score == 0.0;

        if ($needsRescore) {
            try {
                $scoreCalculator = new ScoreCalculatorService();
                $scores = $scoreCalculator->calculatePGScore($session);

                // Hanya update jika ada jawaban benar/salah (menandakan peserta benar-benar menjawab)
                if ($scores['correct_count'] > 0 || $scores['wrong_count'] > 0) {
                    $hasEssay = $session->examQuestions()
                        ->whereHas('question', fn($q) => $q->where('type', 'essay'))
                        ->exists();

                    $session->update([
                        'score_pg'            => $scores['score_pg'],
                        'total_score'         => $scores['score_pg'] + (float) $session->score_essay,
                        'correct_count'       => $scores['correct_count'],
                        'wrong_count'         => $scores['wrong_count'],
                        'unanswered_count'    => $scores['unanswered_count'],
                        'result_status'       => $hasEssay ? 'essay_pending' : 'final',
                        'result_published_at' => $hasEssay ? null : now(),
                    ]);
                    $session->refresh();
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Lazy rescore failed: ' . $e->getMessage());
            }
        }

        $session->load([
            'round.event',
            'participant.user',
            'answers.question.options',
            'answers.selectedOption',
            'certificate',
        ]);

        return view('peserta.result.show', compact('session'));
    }

    public function downloadCertificate(Certificate $certificate)
    {
        if ($certificate->participant->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$certificate->file_path || !file_exists(storage_path('app/' . $certificate->file_path))) {
            return back()->withErrors(['error' => 'Sertifikat belum tersedia.']);
        }

        $certificate->increment('downloaded_count');

        return response()->download(
            storage_path('app/' . $certificate->file_path),
            "Sertifikat-{$certificate->certificate_number}.pdf"
        );
    }
}
