<?php

namespace App\Http\Resources\ShippingMethod;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShippingMethodWithShippingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'code'       => $this->code,
            'is_default' => $this->is_default,
            'shippings'  => $this->shippings,
        ];
    }
}
