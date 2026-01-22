<?php

namespace App\Mail;

use App\Models\Sale;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

/**
 * Mailable class for sending daily sales reports
 */
class DailySalesReport extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Date for which the report is generated.
     */
    public string $date;

    /**
     * List of sales for that day.
     */
    public $sales;

    /**
     * Total sales value for that day.
     */
    public float $totalSales;

    /**
     * Total number of products sold.
     */
    public int $totalItems;

    /**
     * Create a new mailable instance.
     * 
     * @param string $date Date in Y-m-d format
     */
    public function __construct(string $date)
    {
        $this->date = $date;

        // Load sales for the given day
        $this->sales = Sale::with('product')
            ->whereDate('created_at', $date)
            ->get()
            ->groupBy('product_id')
            ->map(function ($productSales) {
                $firstSale = $productSales->first();
                return [
                    'product' => $firstSale->product,
                    'total_quantity' => $productSales->sum('quantity'),
                    'total_amount' => $productSales->sum('total'),
                    'sales_count' => $productSales->count(),
                ];
            })
            ->values();

        // Calculate total value and quantity
        $this->totalSales = Sale::whereDate('created_at', $date)->sum('total');
        $this->totalItems = Sale::whereDate('created_at', $date)->sum('quantity');
    }

    /**
     * Get the message envelope (subject and sender).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Daily Sales Report - ' . $this->date,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.daily-sales-report',
            with: [
                'date' => $this->date,
                'sales' => $this->sales,
                'totalSales' => $this->totalSales,
                'totalItems' => $this->totalItems,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
