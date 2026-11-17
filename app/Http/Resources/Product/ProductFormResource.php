<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Image\ImageResource;
use App\Http\Resources\Parameter\ParameterWithPivotValueResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductFormResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product'        => [
                'id'               => $this->id,
                'title'            => $this->title,
                'article'          => $this->article,
                'description'      => $this->description,
                'content'          => $this->content,
                'price'            => $this->price,
                'old_price'        => $this->old_price,
                'weight'           => $this->weight,
                'quantity'         => $this->quantity,
                'category_id'      => $this->category_id,
                'product_group_id' => $this->product_group_id,
                'parent_id'        => $this->parent_id,
            ],
            'images'         => [],
            'images_current' => ImageResource::collection($this->images)->resolve(),
            'images_clear'   => [],
            'parameters'     => ParameterWithPivotValueResource::collection($this->parameters)->resolve(),
        ];
    }
}
