<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GetProductsRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(GetProductsRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();
        $query = Product::query();

        // Фильтрация по подстроке в name (можно также использовать FULLTEXT: $query->whereFullText('name', $validated['q']))
        if (isset($validated['q'])) {
            $query->where('name', 'like', '%' . $validated['q'] . '%');
        }

        // Фильтрация по минимальной цене
        if (isset($validated['price_from'])) {
            $query->where('price', '>=', $validated['price_from']);
        }

        // Фильтрация по максимальной цене
        if (isset($validated['price_to'])) {
            $query->where('price', '<=', $validated['price_to']);
        }

        // Фильтрация по категории
        if (isset($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // Фильтрация по наличию (true/false)
        if (isset($validated['in_stock'])) {
            $query->where('in_stock', filter_var($validated['in_stock'], FILTER_VALIDATE_BOOLEAN));
        }

        // Фильтрация по минимальному рейтингу
        if (isset($validated['rating_from'])) {
            $query->where('rating', '>=', $validated['rating_from']);
        }

        // Сортировка
        $sort = $validated['sort'] ?? 'newest';
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating_desc' => $query->orderBy('rating', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        // Пагинация (по 10 записей на страницу)
        $products = $query->paginate(10);

        return ProductResource::collection($products);
    }
}
