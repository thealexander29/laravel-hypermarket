<?php

namespace App\Http\Resources\Delivery;

use App\Http\Resources\ShippingMethod\ShippingMethodResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'shipping_method_id'  => $this->shipping_method_id,
            'shipping_method'     => ShippingMethodResource::make($this->shippingMethod)->resolve(),
            'shipping_uuid'       => $this->shipping_uuid,
            'shipping_name'       => $this->shipping_name,
            'region'              => $this->region,
            'city'                => $this->city,
            'address'             => $this->address,
            'latitude'            => $this->latitude,
            'longitude'           => $this->longitude,
            'phone'               => $this->phone,
            'comment'             => $this->comment,
            'warehouse_id'        => $this->warehouse_id,
            'status'              => $this->status,
            'status_title'        => $this->status_title,
            'min_term'            => $this->min_term,
            'max_term'            => $this->max_term,
            'cost'                => $this->cost,
            'shipping_order_uuid' => $this->shipping_order_uuid,
            'track_code'          => $this->track_code,
            'is_delivered'        => $this->is_delivered,
            'is_canceled'         => $this->is_canceled,
            'is_ready'            => $this->is_ready,
            'is_invalided'        => $this->is_invalided,
            'can_send'            => $this->can_send,
            'can_set_ready'       => $this->can_set_ready,
        ];
    }
}
