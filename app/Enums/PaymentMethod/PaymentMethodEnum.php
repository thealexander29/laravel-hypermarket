<?php

namespace App\Enums\PaymentMethod;

use App\Enums\Traits\WithRandom;

enum PaymentMethodEnum: string
{
    use WithRandom;
    /** Оплата при получении */
    case POSTPAY = 'postpay';
    /** Yookassa */
    case YOOKASSA = 'Yookassa';

    public static function titles(): array
    {
        return [
            self::POSTPAY->value  => 'Оплата при получении',
            self::YOOKASSA->value => 'Онлайн оплата',
        ];
    }
}
