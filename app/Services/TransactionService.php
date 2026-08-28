<?php

namespace App\Services;

use App\Components\Payment;
use App\Components\Yookassa;
use App\Enums\Transaction\YookassaPaymentStatusEnum;
use App\Models\Order;
use Exception;

class TransactionService
{
    /**
     * @throws Exception
     */
    public static function storePayment(Order $order): Payment
    {
        return self::storeYookassaPayment($order);
    }

    /**
     * @throws Exception
     */
    public static function storeYookassaPayment(Order $order): Payment
    {
        $yookassaPayment = Yookassa::make()->storePayment($order);
        if ($yookassaPayment?->status !== YookassaPaymentStatusEnum::PENDING->value) {
            throw new Exception('Error processing payment');
        }
        $order->transactions()->create([
            'amount'          => $order->total_sum,
            'yookassa_amount' => $yookassaPayment->amount->value,
            'payment_uuid'    => $yookassaPayment->id,
        ]);
        return Payment::makeFromYookassa($yookassaPayment);
    }
}
