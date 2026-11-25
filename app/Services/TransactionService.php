<?php

namespace App\Services;

use App\Components\Order\OrderDraft;
use App\Components\PaymentMethod\AllPaymentMethods;
use App\Components\PaymentMethod\Yookassa;
use App\Components\Payment\AbstractPayment;
use App\Components\Payment\YookassaPayment;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Enums\Transaction\PaymentStatusEnum;
use App\Enums\Transaction\YookassaPaymentStatusEnum;
use App\Exceptions\Order\OrderStoreTransactionException;
use App\Models\Order;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Facades\Log;

class TransactionService
{
    public const string LOG_CHANNEL = 'transaction';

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
    public static function storePayment(Transaction $transaction): AbstractPayment
    {
        try {
            if ($transaction->can_pay === false) {
                throw new Exception('Не удалось оплатить транзакцию.');
            }
            return match ($transaction->paymentMethod->code) {
                PaymentMethodEnum::YOOKASSA->value => self::storeYookassaPayment($transaction),
                default                            => throw new Exception('Неизвестный метод оплаты.'),
            };
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            throw new OrderStoreTransactionException('Не удалось оплатить транзакцию. Попробуйте позже.');
        }
    }

    /**
     * @throws Exception
     */
    public static function storeYookassaPayment(Transaction $transaction): YookassaPayment
    {
        $payment = Yookassa::make()->storePayment($transaction);
        if ($payment?->status !== YookassaPaymentStatusEnum::PENDING->value) {
            throw new Exception('Error processing payment');
        }
        $transaction->update([
            'external_amount' => $payment->amount,
            'payment_uuid'    => $payment->uuid,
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
