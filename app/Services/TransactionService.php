<?php

namespace App\Services;

use App\Components\Payment;
use App\Components\Yookassa;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use App\Enums\Transaction\YookassaPaymentStatusEnum;
use App\Models\Order;
use App\Models\Transaction;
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

    /**
     * @throws Exception
     */
    public function processCallback(array $data): void
    {
        $event = $data['event'] ?? null;
        if (empty($event)) {
            throw new Exception('Empty request event');
        }
        $objectId = $data['object']['id'] ?? null;
        if (empty($objectId)) {
            throw new Exception('Empty request object id');
        }
        $paymentStatus = YookassaPaymentStatusEnum::valueIdMap()[$event] ?? PaymentStatusEnum::PENDING->value;
        $transaction = Transaction::query()->where('payment_uuid', $objectId)->first();
        if (empty($transaction)) {
            return;
        }
        $transaction->update([
            'status' => $paymentStatus,
        ]);
        if ($paymentStatus === PaymentStatusEnum::SUCCEEDED->value) {
            $transaction->order()->update([
                'status' => OrderStatusEnum::SUCCEEDED->value,
            ]);
        }
    }
}
