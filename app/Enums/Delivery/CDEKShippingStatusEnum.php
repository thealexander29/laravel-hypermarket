<?php

namespace App\Enums\Delivery;

use App\Enums\Traits\WithRandom;

enum CDEKShippingStatusEnum: string
{
    use WithRandom;
    /** Принят */
    case ACCEPTED = 'ACCEPTED';
    /** Некорректный запрос */
    case INVALID = 'INVALID';
    /** Формируется */
    case PROCESSING = 'PROCESSING';
    /** Сформирован */
    case READY = 'READY';
    /** Удален */
    case REMOVED = 'REMOVED';

    /**
     * @return ShippingStatusEnum[]
     */
    public static function valueMap(): array
    {
        return [
            self::ACCEPTED->value   => ShippingStatusEnum::CREATED,
            self::INVALID->value    => ShippingStatusEnum::INVALIDED,
            self::PROCESSING->value => ShippingStatusEnum::SENT,
            self::READY->value      => ShippingStatusEnum::WAS_READY_TO_ISSUE,
            self::REMOVED->value    => ShippingStatusEnum::CANCELED,
        ];
    }
}
