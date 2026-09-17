<?php

namespace App\Models;

use App\Enums\Order\OrderStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;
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
        return $this->carts->sum('total_sum');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'order_id', 'id');
    }

    public function getStatusTitleAttribute(): ?string
    {
        return OrderStatusEnum::titles()[$this->status] ?? null;
    }
}
