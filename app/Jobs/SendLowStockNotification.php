<?php

namespace App\Jobs;

use App\Mail\LowStockNotification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Job za slanje obaveštenja o niskom stanju zaliha
 * 
 * Ovaj job se pokreće kada količina proizvoda padne na nizak nivo.
 * Šalje email dummy admin korisniku sa informacijama o proizvodu.
 */
class SendLowStockNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Proizvod sa niskim stanjem zaliha.
     */
    public Product $product;

    /**
     * Kreira novi job instance.
     * 
     * @param Product $product
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Izvršava job.
     * Pronalazi admin korisnika i šalje mu email obaveštenje.
     */
    public function handle(): void
    {
        try {
            // Pronalaženje admin korisnika (prvi korisnik ili korisnik sa email-om 'admin@example.com')
            $admin = User::where('email', 'admin@example.com')->first();

            // Ako ne postoji admin, kreiramo ga ili uzimamo prvog korisnika
            if (!$admin) {
                $admin = User::first();
            }

            // Ako i dalje ne postoji admin, izlazimo (u produkciji bi trebalo logovati grešku)
            if (!$admin) {
                \Log::warning('Admin korisnik nije pronađen za slanje obaveštenja o niskom stanju zaliha.');
                return;
            }

            // Slanje email-a adminu
            Mail::to($admin->email)->send(new LowStockNotification($this->product));
        } catch (\Exception $e) {
            // Logovanje greške, ali ne bacanje exception-a da ne bi blokirali queue
            \Log::error('Greška pri slanju obaveštenja o niskom stanju zaliha: ' . $e->getMessage());
        }
    }
}
