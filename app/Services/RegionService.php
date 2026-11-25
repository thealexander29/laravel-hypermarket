<?php

namespace App\Services;

use App\Components\ShippingMethod\AbstractShippingMethod;
use App\Components\ShippingMethod\AllShippingMethods;
use App\Models\Region;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class RegionService
{
    public const string LOG_CHANNEL = 'region';

    public static function load(): bool
    {
        try {
            /** @var AbstractShippingMethod $shippingMethod */
            foreach (AllShippingMethods::getAll() as $shippingMethod) {
                $shippingMethod->loadRegions();
            }
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error($exception->getMessage());
            return false;
        }
        return true;
    }

    public static function search(array $data): Collection
    {
        return Region::query()->whereAny([
            'region',
            'city',
        ], 'like', "%{$data['query']}%")->orderBy('sort')->get();
    }
}
