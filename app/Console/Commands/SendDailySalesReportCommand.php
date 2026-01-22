<?php

namespace App\Console\Commands;

use App\Jobs\SendDailySalesReport;
use Illuminate\Console\Command;

/**
 * Console command for sending daily sales report
 * 
 * This command runs every evening (via cron scheduler)
 * and sends sales report to admin user.
 */
class SendDailySalesReportCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:send-daily-report {--date= : Date for which to generate report (format: Y-m-d). If not specified, uses yesterday.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sends daily sales report to admin user';

    /**
     * Execute the console command.
     * 
     * @return int
     */
    public function handle(): int
    {
        // Get date from option or use yesterday
        $date = $this->option('date') ?: now()->subDay()->format('Y-m-d');

        $this->info("Generating report for date: {$date}");

        try {
            // Dispatch job to send report
            SendDailySalesReport::dispatch($date);

            $this->info('Daily sales report job successfully queued.');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error sending daily report: ' . $e->getMessage());

            return Command::FAILURE;
        }
    }
}
