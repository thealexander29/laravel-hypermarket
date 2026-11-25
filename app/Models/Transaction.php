<?php

namespace App\Models;

use App\Enums\Transaction\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function getDateAddedAttribute(): string
    {
        return date('d.m.Y H:i', strtotime($this->created_at));
    }

    public function getStatusTitleAttribute(): ?string
    {
        return PaymentStatusEnum::titles()[$this->status] ?? null;
    }

    public function getIsPaidAttribute(): bool
    {
        return in_array($this->status, PaymentStatusEnum::paid(), true);
    }

    public function getIsCanceledAttribute(): bool
    {
        return in_array($this->status, PaymentStatusEnum::canceled(), true);
    }

    public function getCanPayAttribute(): bool
    {
        return $this->order->can_pay
            && $this->is_paid === false
            && $this->paymentMethod?->is_prepay ?? false;
    }
}
