<?php

namespace App\Services;

use App\Models\ParameterProduct;
use App\Models\Product;
use Illuminate\Support\Collection;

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

    public static function getGroupsByParameter(Product $product): Collection
    {
        $parameterProducts = ParameterProduct::query()->withParameter($product)->get();
        return $parameterProducts->groupBy('parameter_id')->map(
            function (Collection $groupedParameterProducts) {
                return (object)[
                    'title'                      => $groupedParameterProducts->first()->title,
                    'grouped_parameter_products' => $groupedParameterProducts,
                ];
            }
        );
    }
}
