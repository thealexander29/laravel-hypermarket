<?php

namespace App\Components\PaymentMethod;

use App\Components\Payment\PaymentInterface;
use App\Models\Order;

abstract class AbstractPaymentMethod implements PaymentMethodInterface
{
    abstract public static function make(): self;
    abstract public function storePayment(Order $order): PaymentInterface;
}
