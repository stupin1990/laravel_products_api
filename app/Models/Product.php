<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'category_id',
        'in_stock',
        'rating',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'in_stock' => 'boolean',
            'rating' => 'float',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @param Builder $query
     * @param array $filters
     * 
     * @return Builder
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query->when($filters['q'] ?? null, function ($query, $q) {
            $query->whereFullText('name', $q);
        })
        ->when($filters['price_from'] ?? null, function ($query, $price) {
            $query->where('price', '>=', $price);
        })
        ->when($filters['price_to'] ?? null, function ($query, $price) {
            $query->where('price', '<=', $price);
        })
        ->when($filters['category_id'] ?? null, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->when(isset($filters['in_stock']), function ($query) use ($filters) {
            $query->where('in_stock', filter_var($filters['in_stock'], FILTER_VALIDATE_BOOLEAN));
        })
        ->when($filters['rating_from'] ?? null, function ($query, $rating) {
            $query->where('rating', '>=', $rating);
        });
    }

    /**
     * @param Builder $query
     * @param string $sort
     * 
     * @return Builder
     */
    public function scopeSort(Builder $query, string $sort = 'newest'): Builder
    {
        return match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating_desc' => $query->orderBy('rating', 'desc'),
            default => $query->orderBy('created_at', 'desc'), // newest
        };
    }
}
