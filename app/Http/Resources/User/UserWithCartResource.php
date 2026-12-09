<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Cart\CartResource;
use App\Http\Resources\Region\RegionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserWithCartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $region = $this->region;
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'email'              => $this->email,
            'phone'              => $this->phone,
            'carts'              => CartResource::collection($this->carts)->resolve(),
            'carts_total_sum'    => $this->carts_total_sum,
            'carts_total_weight' => $this->carts_total_weight,
            'region'             => $region ? RegionResource::make($this->region)->resolve() : null,
        ];
    }
}
