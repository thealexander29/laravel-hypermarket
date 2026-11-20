<?php

namespace App\Services;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Collection;

class PaymentMethodService
{
    public static function getAll(): Collection
    {
        return PaymentMethod::all();
    }

    public static function getByCodes(array $codes): Collection
    {
        return PaymentMethod::query()->whereIn(
            'code',
            $codes
        )->orderBy('id')->get();
    }
}
