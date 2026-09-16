<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Cart\CartResource;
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
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'email'           => $this->email,
            'carts'           => CartResource::collection($this->carts)->resolve(),
            'carts_total_sum' => $this->carts_total_sum,
        ];
    }
}
