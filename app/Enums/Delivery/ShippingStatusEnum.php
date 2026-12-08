<?php

namespace App\Enums\Delivery;

use App\Enums\Traits\WithRandom;

enum ShippingStatusEnum: int
{
    use WithRandom;
    /** Создан и ожидает действий от менеджера */
    case CREATED = 0;
    /** Отправлен в личный кабинет */
    case SENT = 1;
    /** Успешно доставлен */
    case SUCCEEDED = 2;
    /** Отменен клиентом или магазином */
    case CANCELED = 3;

    public static function titles(): array
    {
        return [
            self::CREATED->value   => 'Создан',
            self::SENT->value      => 'Отправлен',
            self::SUCCEEDED->value => 'Доставлен',
            self::CANCELED->value  => 'Отменен',
        ];
    }

    public static function created(): array
    {
        return [
            self::CREATED->value,
        ];
    }

    public static function delivered(): array
    {
        return [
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
