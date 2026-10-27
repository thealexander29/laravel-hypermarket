<?php

namespace App\Services;

use App\Components\ShippingMethod\AbstractShippingMethod;
use App\Components\ShippingMethod\AllShippingMethods;
use Exception;
use Illuminate\Support\Facades\Log;

class RegionService
{
    public static function load(): bool
    {
        try {
            /** @var AbstractShippingMethod $shippingMethod */
            foreach (AllShippingMethods::getAll() as $shippingMethod) {
                $shippingMethod->loadRegions();
            }
        } catch (Exception $exception) {
            Log::channel('region')->error($exception->getMessage());
            return false;
        }
        return true;
    }
}
