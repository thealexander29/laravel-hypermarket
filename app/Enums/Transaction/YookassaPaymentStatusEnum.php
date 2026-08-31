<?php

namespace App\Enums\Transaction;

enum YookassaPaymentStatusEnum: string
{
    /** Создан и ожидает действий от пользователя */
    case PENDING = 'pending';
    /** Успешно оплачен покупателем, ожидает подтверждения магазином */
    case PAYMENT_WAITING_FOR_CAPTURE = 'payment.waiting_for_capture';
    /** Успешно оплачен и подтвержден магазином */
    case PAYMENT_SUCCEEDED = 'payment.succeeded';
    /** Неуспех оплаты или отменен магазином */
    case PAYMENT_CANCELED = 'payment.canceled';

    public static function valueIdMap(): array
    {
        return [
            self::PENDING->value                     => PaymentStatusEnum::PENDING->value,
            self::PAYMENT_WAITING_FOR_CAPTURE->value => PaymentStatusEnum::WAITING->value,
            self::PAYMENT_SUCCEEDED->value           => PaymentStatusEnum::SUCCEEDED->value,
            self::PAYMENT_CANCELED->value            => PaymentStatusEnum::CANCELED->value,
        ];
    }
}
