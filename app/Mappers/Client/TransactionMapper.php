<?php

namespace App\Mappers\Client;

use App\Exceptions\Transaction\TransactionPayException;
use App\Models\Transaction;

class TransactionMapper
{
    public static function errorPay(Transaction $transaction, TransactionPayException $exception): array
    {
        return [
            'errors'   => [
                $exception->getMessage(),
            ],
            'backUrl'  => route('client.orders.show', $transaction->order->id),
            'backText' => 'Вернуться к заказу',
        ];
    }
}
