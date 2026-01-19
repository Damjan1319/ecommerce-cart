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
 * Mailable klasa za slanje dnevnog izveštaja o prodaji
 */
class DailySalesReport extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Datum za koji se generiše izveštaj.
     */
    public string $date;

    /**
     * Lista prodaja za taj dan.
     */
    public $sales;

    /**
     * Ukupna vrednost prodaje za taj dan.
     */
    public float $totalSales;

    /**
     * Ukupan broj prodanih proizvoda.
     */
    public int $totalItems;

    /**
     * Kreira novu mailable instance.
     * 
     * @param string $date Datum u formatu Y-m-d
     */
    public function __construct(string $date)
    {
        $this->date = $date;

        // Učitavanje prodaja za dati dan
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

        // Izračunavanje ukupne vrednosti i količine
        $this->totalSales = Sale::whereDate('created_at', $date)->sum('total');
        $this->totalItems = Sale::whereDate('created_at', $date)->sum('quantity');
    }

    /**
     * Vraća envelope poruke (naslov i pošiljalac).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Dnevni izveštaj o prodaji - ' . $this->date,
        );
    }

    /**
     * Vraća definiciju sadržaja poruke.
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
     * Vraća priloge za poruku.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
