<?php

namespace App\Enums\Order;

use App\Enums\Traits\WithRandom;

enum OrderStatusEnum: int
{
    use WithRandom;
    /** Ожидает подтверждения магазином */
    case CREATED = 1;
    /** Подтвержден магазином */
    case SUCCEEDED = 2;
    /** Отменен магазином */
    case CANCELED = 3;

    public static function titles(): array
    {
        return [
            self::CREATED->value   => 'Ожидает подтверждения',
            self::SUCCEEDED->value => 'Подтвержден',
            self::CANCELED->value  => 'Отменен',
        ];
    }
}
