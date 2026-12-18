<?php

namespace App\Models;

use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    use HasFactory;

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function getStatusTitleAttribute(): ?string
    {
        return ShippingStatusEnum::titles()[$this->status] ?? null;
    }

    public function getIsDeliveredAttribute(): bool
    {
        return in_array($this->status, ShippingStatusEnum::delivered(), true);
    }

    public function getIsCanceledAttribute(): bool
    {
        return in_array($this->status, ShippingStatusEnum::canceled(), true);
    }

    public function getIsReadyAttribute(): bool
    {
        return in_array($this->status, ShippingStatusEnum::isReady(), true);
    }

    public function getIsInvalidedAttribute(): bool
    {
        return in_array($this->status, ShippingStatusEnum::invalided(), true);
    }

    public function getCanSendAttribute(): bool
    {
        return in_array($this->status, ShippingStatusEnum::canSend(), true)
            && in_array($this->shippingMethod->code, ShippingMethodEnum::canSend(), true);
    }

    public function getCanSetReadyAttribute(): bool
    {
        return in_array($this->status, ShippingStatusEnum::canSetReady(), true)
            && in_array($this->shippingMethod->code, ShippingMethodEnum::canSetReady(), true);
    }
}
