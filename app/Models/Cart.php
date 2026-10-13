<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasFactory;
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function getProductTitleAttribute(): string
    {
        return $this->product->title;
    }

    public function getProductImageUrlAttribute(): string
    {
        return $this->product->preview_image_url;
    }

    public function getTotalSumAttribute(): float
    {
        return ($this->price ?? $this->product->price) * $this->quantity;
    }
}
