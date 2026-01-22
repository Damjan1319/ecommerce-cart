<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Cart Item Model
 * 
 * This model represents items in user's cart.
 * Each item is associated with a user and a product.
 */
class CartItem extends Model
{
    /**
     * The attributes that are mass assignable.
     * Allows safe mass assignment of values.
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    /**
     * The attributes that should be cast.
     * Ensures conversion to appropriate data types.
     */
    protected $casts = [
        'quantity' => 'integer',
    ];

    /**
     * Relationship to user.
     * A cart item belongs to one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship to product.
     * A cart item contains one product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculates total price of item (price * quantity).
     * 
     * @return float
     */
    public function getTotalAttribute(): float
    {
        return $this->quantity * $this->product->price;
    }
}
