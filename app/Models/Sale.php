<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model za prodaju
 * 
 * Ovaj model predstavlja prodaju proizvoda.
 * Koristi se za praćenje prodaje i generisanje dnevnih izveštaja.
 */
class Sale extends Model
{
    /**
     * Imenovana masa dodele za batch operacije.
     * Omogućava bezbednu masovnu dodelu vrednosti.
     */
    protected $fillable = [
        'product_id',
        'user_id',
        'quantity',
        'price',
        'total',
    ];

    /**
     * Tipovi podataka za određena polja.
     * Osigurava konverziju u odgovarajuće tipove podataka.
     */
    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacija ka proizvodu.
     * Prodaja se odnosi na jedan proizvod.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relacija ka korisniku.
     * Prodaja se odnosi na jednog korisnika (kupca).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
