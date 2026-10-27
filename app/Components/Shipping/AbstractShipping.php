<?php

namespace App\Components\Shipping;

abstract class AbstractShipping implements ShippingInterface
{
    public string $uuid;
    public string $name;
    public string $region;
    public string $city;
    public string $address;
    public ?float $latitude = null;
    public ?float $longitude = null;
    public ?string $phone = null;
    public ?string $comment = null;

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
