<?php

namespace App\Enums\Cart;

use App\Enums\Traits\WithRandom;

enum CartStatusEnum: int
{
    use WithRandom;
    /** Не зарезервирован */
    case NOT_RESERVED = 1;
    /** Зарезервирован */
    case RESERVED = 2;

    public static function titles(): array
    {
        return [
            self::NOT_RESERVED->value => 'Не зарезервирован',
            self::RESERVED->value     => 'Зарезервирован',
        ];
    }

    public static function reserved(): array
    {
        return [
            self::RESERVED->value,
        ];
    }
}
