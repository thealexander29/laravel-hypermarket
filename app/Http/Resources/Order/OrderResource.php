<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'total_sum'          => $this->total_sum,
            'total_weight'       => $this->total_weight,
            'paid_amount'        => $this->paid_amount,
            'need_to_pay_amount' => $this->need_to_pay_amount,
            'can_pay'            => $this->can_pay,
        ];
    }
}
