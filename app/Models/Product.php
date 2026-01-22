<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Product Model
 * 
 * This model represents products in the e-commerce system.
 * Each product has a name, price, and stock quantity.
 */
class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     * Allows safe mass assignment of values.
     */
    protected $fillable = [
        'name',
        'price',
        'stock_quantity',
        'description',
    ];

    /**
     * The attributes that should be cast.
     * Ensures conversion to appropriate data types.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
    ];

    /**
     * Relationship to cart items.
     * A product can have multiple items in different users' carts.
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Relationship to sales.
     * A product can be sold multiple times.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Checks if stock level is low.
     * Considered low if less than or equal to 5 units.
     * 
     * @return bool
     */
    public function isLowStock(): bool
    {
        return $this->stock_quantity <= 5;
    }

    /**
     * Checks if product is in stock.
     * 
     * @return bool
     */
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Decreases stock quantity by specified amount.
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
