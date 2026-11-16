<?php

namespace App\Components\Delivery;

use App\Components\Shipping\ShippingInterface;

abstract class AbstractDelivery implements ShippingInterface
{
    public int $min;
    public int $max;
    public float $cost;

    public function __construct(array $data)
    {
        $this->fromArray($data);
    }

    public function fromArray(array $data): void
    {
        foreach ($data as $property => $value) {
            if (property_exists($this, $property)) {
                $this->{$property} = $value;
            }
        }
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
