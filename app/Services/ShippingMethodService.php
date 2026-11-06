<?php

namespace App\Services;

use App\Components\ShippingMethod\AbstractShippingMethod;
use App\Components\ShippingMethod\AllShippingMethods;
use Exception;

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
}
