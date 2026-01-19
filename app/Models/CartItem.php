<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model za stavke korpe
 * 
 * Ovaj model predstavlja stavke u korpi korisnika.
 * Svaka stavka je povezana sa korisnikom i proizvodom.
 */
class CartItem extends Model
{
    /**
     * Imenovana masa dodele za batch operacije.
     * Omogućava bezbednu masovnu dodelu vrednosti.
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    /**
     * Tipovi podataka za određena polja.
     * Osigurava konverziju u odgovarajuće tipove podataka.
     */
    protected $casts = [
        'quantity' => 'integer',
    ];

    /**
     * Relacija ka korisniku.
     * Stavka korpe pripada jednom korisniku.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacija ka proizvodu.
     * Stavka korpe sadrži jedan proizvod.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Izračunava ukupnu cenu stavke (cena * količina).
     * 
     * @return float
     */
    public function getTotalAttribute(): float
    {
        return $this->quantity * $this->product->price;
    }
}
