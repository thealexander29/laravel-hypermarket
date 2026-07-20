<?php

namespace App\Http\Resources\ParameterProduct;

use App\Http\Resources\Parameter\ParameterResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParameterProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product_id'   => $this->product_id,
            'parameter_id' => $this->parameter_id,
            'value'        => $this->value,
            'parameter'    => ParameterResource::make($this->parameter)->resolve(),
        ];
    }
}
