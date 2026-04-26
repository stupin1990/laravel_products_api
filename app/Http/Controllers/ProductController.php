<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetProductsRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * @param GetProductsRequest $request
     * 
     * @return AnonymousResourceCollection
     */
    public function index(GetProductsRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();
        
        $products = Product::query()
            ->with('category')
            ->filter($validated)
            ->sort($validated['sort'] ?? 'newest')
            ->paginate(10);

        return ProductResource::collection($products);
    }
}
