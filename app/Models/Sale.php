<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sale Model
 * 
 * This model represents product sales.
 * Used for tracking sales and generating daily reports.
 */
class Sale extends Model
{
    /**
     * The attributes that are mass assignable.
     * Allows safe mass assignment of values.
     */
    protected $fillable = [
        'product_id',
        'user_id',
        'quantity',
        'price',
        'total',
    ];

    /**
     * The attributes that should be cast.
     * Ensures conversion to appropriate data types.
     */
    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship to product.
     * A sale belongs to one product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relationship to user.
     * A sale belongs to one user (customer).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
