<?php

namespace App\Enums\Transaction;

use App\Enums\Traits\WithRandom;

enum YookassaPaymentStatusEnum: string
{
    use WithRandom;
    /** Создан и ожидает действий от пользователя */
    case PENDING = 'pending';
    /** Успешно оплачен покупателем, ожидает подтверждения магазином */
    case WAITING_FOR_CAPTURE = 'waiting_for_capture';
    /** Успешно оплачен и подтвержден магазином */
    case SUCCEEDED = 'succeeded';
    /** Неуспех оплаты или отменен магазином */
    case CANCELED = 'canceled';

    public static function valueIdMap(): array
    {
        return [
            self::PENDING->value             => PaymentStatusEnum::PENDING->value,
            self::WAITING_FOR_CAPTURE->value => PaymentStatusEnum::WAITING->value,
            self::SUCCEEDED->value           => PaymentStatusEnum::SUCCEEDED->value,
            self::CANCELED->value            => PaymentStatusEnum::CANCELED->value,
        ];
    }
}
