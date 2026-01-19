<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model za proizvode
 * 
 * Ovaj model predstavlja proizvode u e-commerce sistemu.
 * Svaki proizvod ima naziv, cenu i količinu na stanju.
 */
class Product extends Model
{
    /**
     * Imenovana masa dodele za batch operacije.
     * Omogućava bezbednu masovnu dodelu vrednosti.
     */
    protected $fillable = [
        'name',
        'price',
        'stock_quantity',
        'description',
    ];

    /**
     * Tipovi podataka za određena polja.
     * Osigurava konverziju u odgovarajuće tipove podataka.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
    ];

    /**
     * Relacija ka stavkama korpe.
     * Proizvod može imati više stavki u korpama različitih korisnika.
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Relacija ka prodajama.
     * Proizvod može biti prodavan više puta.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Proverava da li je stanje zaliha nisko.
     * Smatra se niskim ako je manje ili jednako 5 komada.
     * 
     * @return bool
     */
    public function isLowStock(): bool
    {
        return $this->stock_quantity <= 5;
    }

    /**
     * Proverava da li je proizvod na stanju.
     * 
     * @return bool
     */
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Smanjuje količinu na stanju za određeni iznos.
     * 
     * @param int $quantity
     * @return bool
     */
    public function decreaseStock(int $quantity): bool
    {
        if ($this->stock_quantity >= $quantity) {
            $this->stock_quantity -= $quantity;
            return $this->save();
        }
        
        return false;
    }
}
