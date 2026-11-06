<?php

namespace App\Components\ShippingMethod;

interface ShippingMethodInterface
{
    public static function make(): self;
    public function getAllShippings(): array;
    public function getCityShippings(string $city): array;
    public function refreshAllShippings(): bool;
    public function loadRegions(): void;
}
