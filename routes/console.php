<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Zakazani zadaci (Cron Jobs)
// Dnevni izveštaj o prodaji - pokreće se svake večeri u 23:00
Schedule::command('sales:send-daily-report')
    ->dailyAt('23:00')
    ->timezone('Europe/Belgrade')
    ->description('Slanje dnevnog izveštaja o prodaji admin korisniku');
