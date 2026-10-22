<?php

namespace App\Enums\ShippingMethod;

use App\Enums\Traits\WithRandom;

enum ShippingMethodEnum: string
{
    use WithRandom;
    /** Самовывоз */
    case PICKUP = 'pickup';
    /** СДЭК */
    case CDEK = 'CDEK';

    public static function titles(): array
    {
        return [
            self::PICKUP->value => 'Самовывоз из магазина',
            self::CDEK->value   => 'Доставка СДЭК',
        ];
    }
}
