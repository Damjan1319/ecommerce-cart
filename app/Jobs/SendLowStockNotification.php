<?php

namespace App\Jobs;

use App\Mail\LowStockNotification;
use App\Models\NotificationLog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Job for sending low stock notifications
 * 
 * This job is triggered when product quantity falls to a low level.
 * Sends email to admin user with product information.
 */
class SendLowStockNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Product with low stock levels.
     */
    public Product $product;

    /**
     * Create a new job instance.
     * 
     * @param Product $product
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Execute the job.
     * Finds admin user and sends email notification.
     */
    public function handle(): void
    {
        // Refresh product to get latest stock quantity
        $this->product->refresh();
        
        // Always log the notification first (even if email fails)
        $stockQuantity = $this->product->stock_quantity;
        $notificationLog = NotificationLog::create([
            'type' => 'low_stock',
            'title' => 'Low Stock Alert: ' . $this->product->name,
            'message' => "Product '{$this->product->name}' has low stock. Only {$stockQuantity} unit(s) remaining.",
            'product_id' => $this->product->id,
            'status' => 'pending',
        ]);

        try {
            // Find admin user (first user or user with email 'admin@example.com')
            $admin = User::where('email', 'admin@example.com')->first();

            // If admin doesn't exist, get first user
            if (!$admin) {
                $admin = User::first();
            }

            // If still no admin, log warning but keep notification log
            if (!$admin) {
                \Log::warning('Admin user not found for sending low stock notification.');
                $notificationLog->update([
                    'status' => 'failed',
                    'error_message' => 'Admin user not found',
                ]);
                return;
            }

            // Send email to admin
            Mail::to($admin->email)->send(new LowStockNotification($this->product));

            // Update notification log to sent
            $notificationLog->update([
                'status' => 'sent',
            ]);

            \Log::info("Low stock notification sent for product: {$this->product->name} ({$stockQuantity} units)");
        } catch (\Exception $e) {
            // Log error, but don't throw exception to avoid blocking queue
            \Log::error('Error sending low stock notification: ' . $e->getMessage());

            // Update notification log to failed
            $notificationLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}
