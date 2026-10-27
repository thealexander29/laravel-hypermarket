<?php

namespace App\Components\ShippingMethod;

class AllShippingMethods
{
    public static function getAll(): array
    {
        return [
            CDEK::make(),
        ];
    }
}
