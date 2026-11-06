<?php

namespace App\Components\ShippingMethod;

use App\Enums\ShippingMethod\ShippingMethodEnum;

class AllShippingMethods
{
    public static function getAll(): array
    {
        return [
            ShippingMethodEnum::PICKUP->value => Pickup::make(),
            ShippingMethodEnum::CDEK->value => CDEK::make(),
        ];
    }

    public static function getByCode(string $code): ?ShippingMethodInterface
    {
        return self::getAll()[$code] ?? null;
    }
}
