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
    /** Готов к выдаче */
    case WAS_READY_TO_ISSUE = 4;
    /** Ошибка обработки */
    case INVALIDED = 5;

    public static function titles(): array
    {
        return [
            self::CREATED->value             => 'Создан',
            self::SENT->value                => 'Отправлен',
            self::SUCCEEDED->value           => 'Доставлен',
            self::CANCELED->value            => 'Отменен',
            self::WAS_READY_TO_ISSUE->value  => 'Готов к выдаче',
            self::INVALIDED->value           => 'Ошибка обработки',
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

    public static function isReady(): array
    {
        return [
            self::WAS_READY_TO_ISSUE->value,
        ];
    }

    public static function invalided(): array
    {
        return [
            self::INVALIDED->value,
        ];
    }

    public static function canSend(): array
    {
        return [
            self::CREATED->value,
            self::INVALIDED->value,
        ];
    }

    public static function canSetReady(): array
    {
        return [
            self::SENT->value,
        ];
    }
}
