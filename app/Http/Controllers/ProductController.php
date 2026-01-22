<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Product\StoreProductService;
use App\Services\Product\UpdateProductService;
use App\Services\Product\DeleteProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Product::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, StoreProductService $service)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sku' => 'required|string|unique:products',
            'quantity' => 'required|integer|min:0',
        ]);

        return $service->execute($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $product;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product, UpdateProductService $service)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'sku' => 'sometimes|string|unique:products,sku,' . $product->id,
            'quantity' => 'sometimes|integer|min:0',
        ]);

        return $service->execute($product, $validated);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product, DeleteProductService $service)
    {
        $service->execute($product);

        return response()->noContent();
    }
}
