<?php

namespace App\Components\ShippingMethod;

interface ShippingMethodInterface
{
    public static function make(): self;
    public function getAllPoints(): array;
    public function getCityPoints(string $city): array;
    public function refreshAllPoints(): bool;
    public function loadRegions(): void;
}
