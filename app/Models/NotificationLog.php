<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Notification Log Model
 * 
 * Stores logs of all notifications sent (low stock, daily reports, etc.)
 */
class NotificationLog extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'title',
        'message',
        'product_id',
        'date',
        'status',
        'error_message',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship to product (for low stock notifications).
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope for low stock notifications.
     */
    public function scopeLowStock($query)
    {
        return $query->where('type', 'low_stock');
    }

    /**
     * Scope for daily report notifications.
     */
    public function scopeDailyReport($query)
    {
        return $query->where('type', 'daily_report');
    }

    /**
     * Scope for successful notifications.
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope for failed notifications.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
