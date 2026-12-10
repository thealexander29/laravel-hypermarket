<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\Cart\OrderCartResource;
use App\Http\Resources\Contact\ContactResource;
use App\Http\Resources\Delivery\DeliveryResource;
use App\Http\Resources\Transaction\TransactionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderWithCartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'user_id'            => $this->user_id,
            'date_added'         => $this->date_added,
            'status'             => $this->status,
            'status_title'       => $this->status_title,
            'carts'              => OrderCartResource::collection($this->carts)->resolve(),
            'total_sum'          => $this->total_sum,
            'total_weight'       => $this->total_weight,
            'deliveries'         => DeliveryResource::collection($this->deliveries)->resolve(),
            'transactions'       => TransactionResource::collection($this->transactions)->resolve(),
            'contacts'           => ContactResource::collection($this->contacts)->resolve(),
            'paid_amount'        => $this->paid_amount,
            'need_to_pay_amount' => $this->need_to_pay_amount,
            'can_pay'            => $this->can_pay,
            'is_reserved'        => $this->is_reserved,
        ];
    }
}
