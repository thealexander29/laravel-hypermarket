<?php

namespace App\Components\PaymentMethod;

interface PaymentMethodInterface
{
    public static function make(): self;
    public function isPostpay(): bool;
    public function isPrepay(): bool;
}
