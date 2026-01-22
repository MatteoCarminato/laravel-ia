<?php

namespace App\Services\Product;

use App\Models\Product;

class UpdateProductService
{
    public function execute(Product $product, array $data)
    {
        $product->update($data);

        return $product;
    }
}
