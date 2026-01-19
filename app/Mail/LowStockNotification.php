<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable klasa za slanje obaveštenja o niskom stanju zaliha
 */
class LowStockNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Proizvod sa niskim stanjem zaliha.
     */
    public Product $product;

    /**
     * Kreira novu mailable instance.
     * 
     * @param Product $product
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Vraća envelope poruke (naslov i pošiljalac).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Upozorenje: Nisko stanje zaliha - ' . $this->product->name,
        );
    }

    /**
     * Vraća definiciju sadržaja poruke.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.low-stock-notification',
            with: [
                'product' => $this->product,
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
