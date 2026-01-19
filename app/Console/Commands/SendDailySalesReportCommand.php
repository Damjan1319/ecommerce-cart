<?php

namespace App\Console\Commands;

use App\Jobs\SendDailySalesReport;
use Illuminate\Console\Command;

/**
 * Console komanda za slanje dnevnog izveštaja o prodaji
 * 
 * Ova komanda se pokreće svake večeri (preko cron scheduler-a)
 * i šalje izveštaj o prodaji admin korisniku.
 */
class SendDailySalesReportCommand extends Command
{
    /**
     * Ime i potpis console komande.
     *
     * @var string
     */
    protected $signature = 'sales:send-daily-report {--date= : Datum za koji se generiše izveštaj (format: Y-m-d). Ako nije naveden, koristi se jučerašnji dan.}';

    /**
     * Opis console komande.
     *
     * @var string
     */
    protected $description = 'Šalje dnevni izveštaj o prodaji admin korisniku';

    /**
     * Izvršava console komandu.
     * 
     * @return int
     */
    public function handle(): int
    {
        // Uzimanje datuma iz opcije ili korišćenje jučerašnjeg dana
        $date = $this->option('date') ?: now()->subDay()->format('Y-m-d');

        $this->info("Generisanje izveštaja za datum: {$date}");

        try {
            // Dispatch job-a za slanje izveštaja
            SendDailySalesReport::dispatch($date);

            $this->info('Job za slanje dnevnog izveštaja je uspešno poslat u queue.');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Greška pri slanju dnevnog izveštaja: ' . $e->getMessage());

            return Command::FAILURE;
        }
    }
}
