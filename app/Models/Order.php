<?php

namespace App\Models;

use App\Enums\Cart\CartStatusEnum;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'order_id', 'id');
    }

    public function getDateAddedAttribute(): string
    {
        return date('d.m.Y H:i', strtotime($this->created_at));
    }

    public function getTotalSumAttribute(): float
    {
        return $this->carts_total_sum + $this->deliveries_total_sum;
    }

    public function getCartsTotalSumAttribute(): float
    {
        return $this->carts->sum('total_sum');
    }

    public function getDeliveriesTotalSumAttribute(): float
    {
        return $this->deliveries->sum('cost');
    }

    public function getTotalWeightAttribute(): int
    {
        return $this->carts->sum('total_weight');
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class, 'order_id', 'id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'order_id', 'id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'order_id', 'id');
    }

    public function contact(): HasOne
    {
        return $this->hasOne(Contact::class, 'order_id', 'id');
    }

    public function getStatusTitleAttribute(): ?string
    {
        return OrderStatusEnum::titles()[$this->status] ?? null;
    }

    public function getIsCompletedAttribute(): bool
    {
        return in_array($this->status, OrderStatusEnum::completed(), true);
    }

    public function getIsCanceledAttribute(): bool
    {
        return in_array($this->status, OrderStatusEnum::canceled(), true);
    }

    public function getPaidAmountAttribute(): float
    {
        return $this->transactions()->whereIn('status', PaymentStatusEnum::paid())->sum('amount');
    }

    public function getNeedToPayAmountAttribute(): float
    {
        return max(0, $this->total_sum - $this->paid_amount);
    }

    public function getCanPayAttribute(): bool
    {
        return $this->is_completed === false
            && $this->is_canceled === false
            && $this->need_to_pay_amount > 0;
    }

    public function getIsReservedAttribute(): bool
    {
        return $this->carts()->where('status', CartStatusEnum::NOT_RESERVED)->count() === 0;
    }
}
