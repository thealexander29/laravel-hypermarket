<?php

namespace App\Services;

use App\Models\Product;

class ParameterProductService
{
    public static function replicateBatch(Product $product, Product $cloneProduct): void
    {
        foreach ($product->parameterProducts as $parameterProduct) {
            $cloneParameterProduct = $parameterProduct->replicate();
            $cloneParameterProduct->product_id = $cloneProduct->id;
            $cloneParameterProduct->push();
        }
    }
}
