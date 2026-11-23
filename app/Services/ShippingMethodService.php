<?php

namespace App\Services;

use App\Components\ShippingMethod\AbstractShippingMethod;
use App\Components\ShippingMethod\AllShippingMethods;
use App\Models\ShippingMethod;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class ShippingMethodService
{
    public static function getShippings(string $code): array
    {
        if (empty(auth()->user()?->region?->city)) {
            return [];
        }
        $shippingMethodComponent = AllShippingMethods::getByCode($code);
        return $shippingMethodComponent?->getCityShippings(auth()->user()->region->city) ?? [];
    }

    public static function load(): bool
    {
        try {
            /** @var AbstractShippingMethod $shippingMethod */
            foreach (AllShippingMethods::getAll() as $shippingMethod) {
                $shippingMethod->refreshAllShippings();
            }
        } catch (Exception $exception) {
            return false;
        }
        return true;
    }

    public static function getAll(): Collection
    {
        return ShippingMethod::all();
    }

    public static function getByCodes(array $codes): Collection
    {
        return ShippingMethod::query()->whereIn(
            'code',
            $codes
        )->orderBy('id')->get();
    }
}
