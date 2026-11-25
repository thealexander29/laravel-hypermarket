<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
            'amount'          => $this->amount,
            'external_amount' => $this->external_amount,
            'payment_uuid'    => $this->payment_uuid,
            'status'          => $this->status,
            'status_title'    => $this->status_title,
            'date_added'      => $this->date_added,
            'is_paid'         => $this->is_paid,
            'is_canceled'     => $this->is_canceled,
            'can_pay'         => $this->can_pay,
        ];
    }
}
