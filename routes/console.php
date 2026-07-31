<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * ════════════════════════════════════════════════
 * QUEUE WORKER untuk Hostinger Shared Hosting
 * 
 * Jalankan via cPanel Cron Job (setiap menit):
 *   * * * * * cd /home/u664715641/domains/e-testgo.hvmdigital.id/public_html && php artisan schedule:run >> /dev/null 2>&1
 * 
 * Job scoring akan diproses dalam maks 60 detik setelah submit.
 * ════════════════════════════════════════════════
 */
Schedule::command('queue:work database --stop-when-empty --tries=3 --max-time=55')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();
