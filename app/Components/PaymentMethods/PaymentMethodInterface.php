<?php

namespace App\Components\PaymentMethods;

use App\Components\Payments\YookassaPayment;
use App\Models\Order;

interface PaymentMethodInterface
{
    public static function make(): self;
    public function storePayment(Order $order): YookassaPayment;
}
