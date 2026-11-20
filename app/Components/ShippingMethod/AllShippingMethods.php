<?php

namespace App\Components\ShippingMethod;

use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Services\ShippingMethodService;

class AllShippingMethods
{
    public static function getAll(): array
    {
        $allShippingMethods = [];
        foreach (ShippingMethodService::getAll() as $model) {
            $shippingMethod = match ($model->code) {
                ShippingMethodEnum::PICKUP->value => Pickup::make(),
                ShippingMethodEnum::CDEK->value   => CDEK::make(),
                default                           => null,
            };
            if ($shippingMethod !== null) {
                $allShippingMethods[$model->code] = $shippingMethod;
            }
        }
        return $allShippingMethods;
    }

    public static function getByCode(string $code): ?ShippingMethodInterface
    {
        return self::getAll()[$code] ?? null;
    }
}
