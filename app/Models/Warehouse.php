<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use HasFactory;

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'parent_id', 'id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Warehouse::class, 'parent_id', 'id');
    }

    public function getTermAttribute(): int
    {
        return $this->parent_term + $this->parent?->term ?? 0;
    }
}
