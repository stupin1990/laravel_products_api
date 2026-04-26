<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetProductsRequest;
use App\Http\Resources\ProductResource;
use App\Http\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(GetProductsRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $products = (new ProductService())
            ->filter($validated)
            ->sort($validated['sort'] ?? 'newest')
            ->getQuery()
            ->paginate(10);

        return response()->json(ProductResource::collection($products));
    }
}
