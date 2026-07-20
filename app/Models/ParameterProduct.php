<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParameterProduct extends Model
{
    protected $table = 'parameter_product';

    public function parameter(): BelongsTo
    {
        return $this->belongsTo(Parameter::class);
    }

    public function getTitleAttribute(): string
    {
        return $this->parameter->title;
    }

    public function scopeWithParameter(Builder $builder, Product $product): Builder
    {
        return $builder
            ->whereIn('product_id', $product->siblingProducts->pluck('id'))
            ->whereHas('parameter', function (Builder $builder) {
                return $builder->where('is_show_card', true);
            })
            ->with('parameter')
            ->orderBy('value');
    }
}
