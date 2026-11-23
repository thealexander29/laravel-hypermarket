<?php

namespace App\Models;

use App\Services\ShippingMethodService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    use HasFactory;

    public function getShippingsAttribute(): array
    {
        return ShippingMethodService::getShippings($this->code);
    }
}
