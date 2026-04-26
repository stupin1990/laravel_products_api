<?php

namespace App\Http\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class ProductService
{
    private Builder $query;

    public function __construct()
    {
        $this->query = Product::query();
    }

    public function getQuery() {
        return $this->query;
    }

    /**
     * Apply filters to the query.
     */
    public function filter(array $filters)
    {
        $this->query->with('category');

        if (isset($filters['q'])) {
            $this->query->where('name', 'like', '%' . $filters['q'] . '%');
        }

        if (isset($filters['price_from'])) {
            $this->query->where('price', '>=', $filters['price_from']);
        }

        if (isset($filters['price_to'])) {
            $this->query->where('price', '<=', $filters['price_to']);
        }

        if (isset($filters['category_id'])) {
            $this->query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['in_stock'])) {
            $this->query->where('in_stock', filter_var($filters['in_stock'], FILTER_VALIDATE_BOOLEAN));
        }

        if (isset($filters['rating_from'])) {
            $this->query->where('rating', '>=', $filters['rating_from']);
        }

        return $this;
    }

    /**
     * Apply sorting to the query.
     */
    public function sort(string $sort)
    {
        match ($sort) {
            'price_asc' => $this->query->orderBy('price', 'asc'),
            'price_desc' => $this->query->orderBy('price', 'desc'),
            'rating_desc' => $this->query->orderBy('rating', 'desc'),
            'newest' => $this->query->orderBy('created_at', 'desc'),
            default => $this->query->orderBy('created_at', 'desc'),
        };

        return $this;
    }
}