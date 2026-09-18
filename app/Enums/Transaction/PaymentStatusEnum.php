<?php

namespace App\Enums\Transaction;

use App\Enums\Traits\WithRandom;

enum PaymentStatusEnum: int
{
    use WithRandom;
    /** Создан и ожидает действий от пользователя */
    case PENDING = 0;
    /** Успешно оплачен покупателем, ожидает подтверждения магазином */
    case WAITING = 1;
    /** Успешно оплачен и подтвержден магазином */
    case SUCCEEDED = 2;
    /** Неуспех оплаты или отменен магазином */
    case CANCELED = 3;

    public static function titles(): array
    {
        return [
            self::PENDING->value   => 'Создан',
            self::WAITING->value   => 'Оплачен, ожидает подтверждения',
            self::SUCCEEDED->value => 'Оплачен, подтвержден',
            self::CANCELED->value  => 'Отменен',
        ];
    }

    public static function paid(): array
    {
        return [
            self::WAITING->value,
            self::SUCCEEDED->value,
        ];
    }

    public static function canceled(): array
    {
        return [
            self::CANCELED->value,
        ];
    }
}
