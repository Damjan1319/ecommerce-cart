<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduled tasks (Cron Jobs)
// Daily sales report - runs every evening at 23:00
Schedule::command('sales:send-daily-report')
    ->dailyAt('23:00')
    ->timezone('Europe/Belgrade')
    ->description('Send daily sales report to admin user');
