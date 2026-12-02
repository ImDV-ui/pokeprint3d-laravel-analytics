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
        'status',
        'shipping_status',
        'tracking_code',
        'subtotal',
        'shipping_cost',
        'tax',
        'total',
        'shipping_name',
        'shipping_email',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'payment_method',
        'notes',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(Analytic::class);
    }

    public static function statusLabels(): array
    {
        return [
            'pending' => 'Pendiente',
            'printing' => 'Imprimiendo 3D',
            'painting' => 'Pintado & Curado',
            'quality_check' => 'Control de Calidad',
            'shipped' => 'Enviado',
            'delivered' => 'Entregado',
            'cancelled' => 'Cancelado',
        ];
    }

    public static function shippingStatusLabels(): array
    {
        return [
            'pending' => 'Pendiente de preparación',
            'preparing' => 'Preparando paquete',
            'in_transit' => 'En tránsito',
            'out_for_delivery' => 'En reparto',
            'delivered' => 'Entregado',
            'cancelled' => 'Cancelado',
        ];
    }

    public function getShippingProgressAttribute(): int
    {
        return match ($this->shipping_status) {
            'pending' => 15,
            'preparing' => 35,
            'in_transit' => 65,
            'out_for_delivery' => 85,
            'delivered' => 100,
            'cancelled' => 0,
            default => 10,
        };
    }
}
