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
}
