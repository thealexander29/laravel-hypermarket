<?php

namespace App\Http\Resources\ParameterProduct;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupedParameterProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $parameterProducts = ParameterProductResource::collection(
            $this->grouped_parameter_products
        )->resolve();
        return [
            'title'              => $this->title,
            'parameter_products' => $parameterProducts,
        ];
    }
}
