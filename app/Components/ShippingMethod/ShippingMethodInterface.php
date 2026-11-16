<?php

namespace App\Components\ShippingMethod;

use App\Components\Delivery\DeliveryInterface;
use App\Components\Shipping\ShippingInterface;

interface ShippingMethodInterface
{
    public static function make(): self;
    public function getAllShippings(): array;
    public function getCityShippings(string $city): array;
    public function refreshAllShippings(): bool;
    public function loadRegions(): void;
    public function getTariff(ShippingInterface $shipping, int $weight): ?DeliveryInterface;
}
