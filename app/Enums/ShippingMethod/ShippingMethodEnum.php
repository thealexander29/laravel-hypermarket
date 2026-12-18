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

    public static function enabled(): array
    {
        return [
            self::PICKUP->value,
            self::CDEK->value,
        ];
    }

    public static function enabledPostpay(): array
    {
        return [
            self::PICKUP->value,
        ];
    }

    public static function enabledPrepay(): array
    {
        return [
            self::PICKUP->value,
            self::CDEK->value,
        ];
    }

    public static function withSyncronizeStatus(): array
    {
        return [
            self::CDEK->value,
        ];
    }

    public static function canSend(): array
    {
        return [
            self::PICKUP->value,
            self::CDEK->value,
        ];
    }

    public static function canSetReady(): array
    {
        return [
            self::PICKUP->value,
        ];
    }
}
