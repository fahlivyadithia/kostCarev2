<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'total_price',
        'order_date',
        'order_time',
        'address',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (is_null($order->total_price) && $order->service_id) {
                $order->total_price = Service::whereKey($order->service_id)->value('price');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(Assignment::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        return (float) ($this->total_price ?? $this->service?->price ?? 0);
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp'.number_format($this->effective_price, 0, ',', '.');
    }
}
