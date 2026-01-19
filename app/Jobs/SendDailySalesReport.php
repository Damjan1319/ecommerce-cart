<?php

namespace App\Jobs;

use App\Mail\DailySalesReport;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Job za slanje dnevnog izveštaja o prodaji
 * 
 * Ovaj job se pokreće svake večeri i šalje izveštaj
 * o svim proizvodima koji su prodati tog dana admin korisniku.
 */
class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    /**
     * Datum za koji se generiše izveštaj.
     */
    public string $date;

    /**
     * Kreira novi job instance.
     * 
     * @param string $date Datum u formatu Y-m-d
     */
    public function __construct(string $date)
    {
        $this->date = $date;
    }

    /**
     * Izvršava job.
     * Pronalazi admin korisnika i šalje mu email sa dnevnim izveštajem.
     */
    public function handle(): void
    {
        try {
            // Pronalaženje admin korisnika
            $admin = User::where('email', 'admin@example.com')->first();

            // Ako ne postoji admin, kreiramo ga ili uzimamo prvog korisnika
            if (!$admin) {
                $admin = User::first();
            }

            // Ako i dalje ne postoji admin, izlazimo
            if (!$admin) {
                \Log::warning('Admin korisnik nije pronađen za slanje dnevnog izveštaja.');
                return;
            }

            // Slanje email-a adminu sa dnevnim izveštajem
            Mail::to($admin->email)->send(new DailySalesReport($this->date));
        } catch (\Exception $e) {
            // Logovanje greške
            \Log::error('Greška pri slanju dnevnog izveštaja: ' . $e->getMessage());
        }
    }
}
