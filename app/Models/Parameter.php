<?php

namespace App\Models;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parameter extends Model
{
    use HasFactory;

    public function getFilterTypeTitleAttribute(): ?string
    {
        return ParameterFilterTypeEnum::map()[$this->filter_type] ?? null;
    }
}
