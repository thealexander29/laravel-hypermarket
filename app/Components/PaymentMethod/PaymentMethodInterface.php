<?php

namespace App\Components\PaymentMethod;

use App\Components\Payment\PaymentInterface;
use App\Models\Order;

interface PaymentMethodInterface
{
    public static function make(): self;
    public function storePayment(Order $order): PaymentInterface;
}
