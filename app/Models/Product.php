<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'category',
        'scale',
        'material',
        'finish',
        'height_cm',
        'print_hours',
        'price',
        'original_price',
        'stock',
        'is_featured',
        'is_active',
        'description',
        'image_url',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'height_cm' => 'decimal:1',
            'price' => 'decimal:2',
            'original_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'tags' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(Analytic::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (! $this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    public static function categories(): array
    {
        return [
            'Fuego',
            'Agua',
            'Eléctrico',
            'Planta',
            'Fantasma',
            'Legendarios',
            'Clásicos',
        ];
    }

    public static function materials(): array
    {
        return [
            'Resina 8K',
            'PLA+ Mate',
            'Resina Translúcida',
        ];
    }

    public static function scales(): array
    {
        return ['Pequeña (12 cm)', 'Mediana (18 cm)', 'Grande (25 cm)'];
    }

    public static function finishes(): array
    {
        return [
            'Pintada a mano',
            'Acabado Mate',
            'Sin pintar (DIY)',
        ];
    }
}
