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
            'Anime & Manga',
            'Sci-Fi & Mecha',
            'Fantasía & RPG',
            'Videojuegos',
            'Bustos & Esculturas',
            'Edición Limitada',
        ];
    }

    public static function materials(): array
    {
        return [
            'Resina 8K Ultra HD',
            'Resina UV Premium',
            'Resina Translúcida LED',
            'PLA+ Silk Metálico',
        ];
    }

    public static function scales(): array
    {
        return ['1:4', '1:6', '1:8', '1:10', '1:12', 'Busto'];
    }

    public static function finishes(): array
    {
        return [
            'Pintada a mano',
            'Sin pintar (Kit DIY)',
            'Acabado Metálico',
            'Efecto Mármol / Bronce',
        ];
    }
}
