<?php

namespace App\Services;

use App\Components\Order\OrderDraft;
use App\Components\PaymentMethod\Yookassa;
use App\Components\Payment\AbstractPayment;
use App\Components\Payment\YookassaPayment;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use App\Enums\Transaction\YookassaPaymentStatusEnum;
use App\Exceptions\Order\OrderStoreTransactionException;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use Exception;

class TransactionService
{
    /**
     * @throws OrderStoreTransactionException
     */
    public static function store(Order $order, OrderDraft $orderDraft): void
    {
        try {
            $paymentMethod = $orderDraft->getPaymentMethod();
            $order->transactions()->create([
                'payment_method_id' => $paymentMethod->id,
                'amount'            => $order->need_to_pay_amount,
            ]);
        } catch (Exception $exception) {
            throw new OrderStoreTransactionException('Не удалось оплатить транзакцию.');
        }
    }

    /**
     * @throws OrderStoreTransactionException
     */
    public static function storePayment(Order $order): AbstractPayment
    {
        try {
            return self::storeYookassaPayment($order);
        } catch (Exception $exception) {
            throw new OrderStoreTransactionException('Не удалось оплатить заказ. Попробуйте позже.');
        }
    }

    /**
     * @throws Exception
     */
    public static function storeYookassaPayment(Order $order): YookassaPayment
    {
        if ($order->can_pay === false) {
            throw new Exception('Order cannot pay');
        }
        $payment = Yookassa::make()->storePayment($order);
        if ($payment?->status !== YookassaPaymentStatusEnum::PENDING->value) {
            throw new Exception('Error processing payment');
        }
        $paymentMethod = PaymentMethod::query()->where('code', PaymentMethodEnum::YOOKASSA->value)->first();
        $order->transactions()->create([
            'payment_method_id' => $paymentMethod->id,
            'amount'            => $order->need_to_pay_amount,
            'external_amount'   => $payment->amount,
            'payment_uuid'      => $payment->uuid,
        ]);
        return $payment;
    }

    /**
     * @throws Exception
     */
    public static function processCallback(array $data): void
    {
        if (empty($data['object']) || is_array($data['object']) === false) {
            throw new Exception('Empty request object');
        }
        $objectId = $data['object']['id'] ?? null;
        $objectStatus = $data['object']['status'] ?? null;
        if (empty($objectId) || empty($objectStatus)) {
            throw new Exception('Empty request object data');
        }
        if (is_string($objectId) === false || is_string($objectStatus) === false) {
            throw new Exception('Invalid request object data');
        }
        $paymentStatus = YookassaPaymentStatusEnum::valueIdMap()[$objectStatus] ?? PaymentStatusEnum::PENDING->value;
        $transaction = Transaction::query()->where('payment_uuid', $objectId)->first();
        if (empty($transaction)) {
            throw new Exception('Empty transaction');
        }
        $transaction->update([
            'status' => $paymentStatus,
        ]);
        $orderStatus = match ($paymentStatus) {
            PaymentStatusEnum::WAITING->value   => OrderStatusEnum::CREATED->value,
            PaymentStatusEnum::SUCCEEDED->value => OrderStatusEnum::SUCCEEDED->value,
            PaymentStatusEnum::CANCELED->value  => OrderStatusEnum::CANCELED->value,
            default                             => null,
        };
        if ($orderStatus !== null) {
            $transaction->order()->update([
                'status' => $orderStatus,
            ]);
        }
    }
}
