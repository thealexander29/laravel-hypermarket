<?php

namespace App\Components\ShippingMethod;

abstract class AbstractShippingMethod implements ShippingMethodInterface
{
    abstract public static function make(): self;
}
