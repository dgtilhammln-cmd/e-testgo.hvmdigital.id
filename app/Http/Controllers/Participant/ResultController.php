<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\{ExamSession, Certificate};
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
        // Jika Queue job belum sempat berjalan (contoh:
        // cron belum 1 menit), hitung skor di sini.
        // Idempotent: hanya berjalan jika score masih 0.
        // ════════════════════════════════════════════════
        if ($session->isSubmitted() && $session->result_status === 'pg_scored' && $session->total_score === null) {
            try {
                $job = new \App\Jobs\ScoreExamJob($session->id);
                $job->handle();
                $session->refresh();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Lazy scoring failed: ' . $e->getMessage());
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
