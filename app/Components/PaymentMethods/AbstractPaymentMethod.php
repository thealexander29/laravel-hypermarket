<?php

namespace App\Components\PaymentMethods;

use App\Components\Payments\PaymentInterface;
use App\Models\Order;

abstract class AbstractPaymentMethod implements PaymentMethodInterface
{
    abstract public static function make(): self;
    abstract public function storePayment(Order $order): PaymentInterface;
}
