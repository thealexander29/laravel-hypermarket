<?php

namespace App\Services;

use App\Exceptions\Order\OrderStoreContactException;
use App\Models\Order;
use Exception;

class ContactService
{
    public static function store(Order $order, array $data): void
    {

        try {
            $order->contacts()->create($data['contact']);
        } catch (Exception $exception) {
            throw new OrderStoreContactException('Не удалось создать контакт.');
        }
    }
}
