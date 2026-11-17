<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Cart\CartResource;
use App\Http\Resources\Image\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductWithGroupedParameterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $cart = $this->cart;
        return [
            'id'                => $this->id,
            'title'             => $this->title,
            'article'           => $this->article,
            'description'       => $this->description,
            'content'           => $this->content,
            'price'             => $this->price,
            'old_price'         => $this->old_price,
            'weight'            => $this->weight,
            'quantity'          => $this->quantity,
            'category_id'       => $this->category_id,
            'product_group_id'  => $this->product_group_id,
            'group_products'    => ProductResource::collection($this->group_products)->resolve(),
            'parent_id'         => $this->parent_id,
            'has_children'      => $this->has_children,
            'images'            => ImageResource::collection($this->images)->resolve(),
            'preview_image_url' => $this->preview_image_url,
            'parameters'        => $this->grouped_parameters,
            'cart'              => $cart ? CartResource::make($cart)->resolve() : null,
        ];
    }
}
