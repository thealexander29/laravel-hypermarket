<?php

namespace App\Components\ShippingMethod;

use App\Components\Delivery\DeliveryInterface;
use App\Components\Shipping\ShippingInterface;

interface ShippingMethodInterface
{
    public static function make(): self;
    public static function getCode(): string;
    public function getAllShippings(): array;
    public function getCityShippings(string $city): array;
    public function refreshAllShippings(): bool;
    public function loadRegions(): void;
    public function getDelivery(ShippingInterface $shipping, int $weight): ?DeliveryInterface;
    public function isEnabledPostpay(): bool;
    public function isEnabledPrepay(): bool;
}
