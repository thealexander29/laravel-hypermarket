<?php

namespace App\Http\Resources\Cart;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderCartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'product_id'   => $this->product_id,
            'article'      => $this->article,
            'title'        => $this->title,
            'price'        => $this->price,
            'old_price'    => $this->old_price,
            'quantity'     => $this->quantity,
            'total_sum'    => $this->total_sum,
            'total_weight' => $this->total_weight,
            'status'       => $this->status,
            'status_title' => $this->status_title,
            'is_reserved'  => $this->is_reserved,
        ];
    }
}
