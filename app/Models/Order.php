<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'baking' => 'Dipanggang',
        'ready' => 'Siap',
        'out_for_delivery' => 'Dalam pengantaran',
        'delivered' => 'Terkirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const ADMIN_STATUSES = [
        'pending' => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'baking' => 'Dipanggang',
        'ready' => 'Siap',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'user_id',
        'driver_id',
        'code',
        'status',
        'fulfillment',
        'address',
        'notes',
        'scheduled_date',
        'scheduled_time',
        'payment_method',
        'subtotal',
        'delivery_fee',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'subtotal' => 'integer',
            'delivery_fee' => 'integer',
            'total' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getFulfillmentLabelAttribute(): string
    {
        return $this->fulfillment === 'delivery' ? 'Antar' : 'Ambil di toko';
    }

    public function getPaymentLabelAttribute(): string
    {
        return $this->payment_method === 'transfer' ? 'Transfer' : 'Bayar di toko';
    }

    public function getTotalLabelAttribute(): string
    {
        return 'Rp '.number_format($this->total, 0, ',', '.');
    }

    public function getProgressStepAttribute(): int
    {
        return match ($this->status) {
            'pending' => 0,
            'confirmed' => 1,
            'baking' => 2,
            'ready' => 3,
            'out_for_delivery' => 4,
            'delivered' => 5,
            'completed' => $this->fulfillment === 'delivery' ? 5 : 4,
            default => 0,
        };
    }
}
