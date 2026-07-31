<?php

namespace App\Jobs;

use App\Models\ExamSession;
use App\Services\ScoreCalculatorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScoreExamJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Jumlah percobaan ulang jika job gagal.
     */
    public int $tries = 3;

    /**
     * Timeout per percobaan (detik).
     */
    public int $timeout = 120;

    /**
     * Delay antar retry (detik): 10s, 30s, 60s
     */
    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function __construct(public readonly int $sessionId) {}

    public function handle(): void
    {
        $session = ExamSession::find($this->sessionId);

        if (!$session) {
            Log::warning("ScoreExamJob: Session #{$this->sessionId} tidak ditemukan.");
            return;
        }

        // Idempotent check - sudah di-score sebelumnya
        if ($session->result_status === 'final') {
            return;
        }

        DB::transaction(function () use ($session) {
            $scoreCalculator = new ScoreCalculatorService();
            $scores = $scoreCalculator->calculatePGScore($session);

            $hasEssay = $session->examQuestions()
                ->whereHas('question', fn($q) => $q->where('type', 'essay'))
                ->exists();

            $session->update([
                'score_pg'              => $scores['score_pg'],
                'correct_count'         => $scores['correct_count'],
                'wrong_count'           => $scores['wrong_count'],
                'unanswered_count'      => $scores['unanswered_count'],
                'total_score'           => $scores['score_pg'],
                'result_status'         => $hasEssay ? 'essay_pending' : 'final',
                'result_published_at'   => $hasEssay ? null : now(),
            ]);
        });

        Log::info("ScoreExamJob: Session #{$this->sessionId} berhasil di-score.");
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("ScoreExamJob GAGAL untuk Session #{$this->sessionId}: " . $exception->getMessage());
    }
}
