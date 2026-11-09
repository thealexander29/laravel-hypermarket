<?php

namespace App\Http\Resources\Warehouse;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'uuid'        => $this->uuid,
            'title'       => $this->title,
            'region'      => $this->region,
            'city'        => $this->city,
            'address'     => $this->address,
            'latitude'    => $this->latitude,
            'longitude'   => $this->longitude,
            'phone'       => $this->phone,
            'comment'     => $this->comment,
            'parent_id'   => $this->parent_id,
            'parent_term' => $this->parent_term,
        ];
    }
}
