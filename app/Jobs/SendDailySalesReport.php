<?php

namespace App\Jobs;

use App\Mail\DailySalesReport;
use App\Models\NotificationLog;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Job for sending daily sales reports
 * 
 * This job runs every evening and sends a report
 * about all products sold that day to the admin user.
 */
class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    /**
     * Date for which the report is generated.
     */
    public string $date;

    /**
     * Create a new job instance.
     * 
     * @param string $date Date in Y-m-d format
     */
    public function __construct(string $date)
    {
        $this->date = $date;
    }

    /**
     * Execute the job.
     * Finds admin user and sends email with daily report.
     */
    public function handle(): void
    {
        try {
            // Find admin user
            $admin = User::where('email', 'admin@example.com')->first();

            // If admin doesn't exist, get first user
            if (!$admin) {
                $admin = User::first();
            }

            // If still no admin, exit
            if (!$admin) {
                \Log::warning('Admin user not found for sending daily report.');
                return;
            }

            // Get sales count and total for the date
            $sales = Sale::whereDate('created_at', $this->date)->get();
            $totalSales = $sales->sum('total');
            $salesCount = $sales->count();

            // Send email to admin with daily report
            Mail::to($admin->email)->send(new DailySalesReport($this->date));

            // Log successful notification
            NotificationLog::create([
                'type' => 'daily_report',
                'title' => 'Daily Sales Report - ' . $this->date,
                'message' => "Daily sales report sent. Total sales: {$salesCount} transactions, Total revenue: $" . number_format($totalSales, 2),
                'date' => $this->date,
                'status' => 'sent',
            ]);
        } catch (\Exception $e) {
            // Log error
            \Log::error('Error sending daily report: ' . $e->getMessage());

            // Log failed notification
            NotificationLog::create([
                'type' => 'daily_report',
                'title' => 'Daily Sales Report Failed - ' . $this->date,
                'message' => "Failed to send daily sales report for {$this->date}.",
                'date' => $this->date,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}
