<?php

namespace App\Services\Product;

use App\Models\Product;

class StoreProductService
{
    public function execute(array $data)
    {
        return Product::create($data);
    }
}
