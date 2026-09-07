<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Category extends Model
{
    use HasFactory;
    protected $with = ['parent', 'children'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function parameterProducts(): HasManyThrough
    {
        return $this->hasManyThrough(ParameterProduct::class, Product::class, 'category_id', 'product_id', 'id', 'id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id')->without('children');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id', 'id')->without('parent');
    }
}
