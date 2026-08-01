<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ExamSession;
use App\Services\ScoreCalculatorService;

class RescoreAllSessions extends Command
{
    protected $signature = 'exam:rescore-all';
    protected $description = 'Rescore all submitted exam sessions (fix sessions with score=0)';

    public function handle(): int
    {
        $sessions = ExamSession::whereIn('status', ['submitted', 'auto_submitted'])->get();
        $calc = new ScoreCalculatorService();

        $this->info("Found {$sessions->count()} sessions to rescore...");

        foreach ($sessions as $session) {
            try {
                $scores = $calc->calculatePGScore($session);
                $hasEssay = $session->examQuestions()
                    ->whereHas('question', fn($q) => $q->where('type', 'essay'))
                    ->exists();

                $session->update([
                    'score_pg'            => $scores['score_pg'],
                    'score_essay'         => 0,
                    'total_score'         => $scores['score_pg'],
                    'correct_count'       => $scores['correct_count'],
                    'wrong_count'         => $scores['wrong_count'],
                    'unanswered_count'    => $scores['unanswered_count'],
                    'result_status'       => $hasEssay ? 'essay_pending' : 'final',
                    'result_published_at' => $hasEssay ? null : now(),
                ]);

                $this->line("  Session #{$session->id}: pg={$scores['score_pg']} benar={$scores['correct_count']} salah={$scores['wrong_count']}");
            } catch (\Throwable $e) {
                $this->error("  ERROR Session #{$session->id}: " . $e->getMessage());
            }
        }

        $this->info('Done!');
        return 0;
    }
}
