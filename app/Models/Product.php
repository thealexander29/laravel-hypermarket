<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use App\Observers\ProductObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[ObservedBy(ProductObserver::class)]
class Product extends Model
{
    use HasFactory;
    use HasFilter;
    protected $with = ['images', 'parameters', 'parent', 'children'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'product_id', 'id');
    }

    public function parameters(): BelongsToMany
    {
        return $this->belongsToMany(Parameter::class)->withPivot('value');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id')->without('children');
    }

    public function siblingProducts(): HasMany
    {
        $parent = $this->parent ?? new Product();
        return $parent->children();
    }

    public function children(): HasMany
    {
        return $this->hasMany(Product::class, 'parent_id', 'id')->without('parent');
    }

    public function getHasChildrenAttribute(): bool
    {
        return $this->children->isNotEmpty();
    }

    public function getPreviewImageUrlAttribute(): string
    {
        return $this->images->first()->url ?? '/storage/no_image.jpg';
    }

    public function scopeByCategories(Builder $builder, Collection $categories): Builder
    {
        return $builder
            ->whereIn('category_id', $categories->pluck('id'))
            ->whereNotNull('parent_id');
    }

    public function parameterProducts(): HasMany
    {
        return $this->hasMany(ParameterProduct::class, 'product_id', 'id');
    }

    public function getGroupedParametersAttribute(): array
    {
        return $this->parameters->groupBy('id')->map(function (Collection $parameters) {
            $parameter = $parameters->first();
            return [
                'title'  => $parameter->title,
                'label'  => $parameter->label,
                'values' => $parameters->pluck('pivot.value')->toArray(),
            ];
        })->values()->toArray();
    }

    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class);
    }

    public function getGroupProductsAttribute(): Collection
    {
        return $this->productGroup->products()
            ->whereNot('parent_id', $this->parent_id)
            ->distinct('parent_id')
            ->get();
    }

    public function getCartAttribute(): ?Cart
    {
        return auth()->user()->carts->where('product_id', $this->id)->first();
    }
}
