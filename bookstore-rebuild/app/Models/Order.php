<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'grand_total',
        'payment_method',
        'payment_status',
        'order_status',
        'delivery_address',
        'recipient_name',
        'recipient_phone',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'grand_total' => 'decimal:2',
        ];
    }

    /**
     * An order belongs to the buyer.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * An order contains multiple item rows.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
