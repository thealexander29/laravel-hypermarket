<?php

namespace App\Components\ShippingMethod;

interface ShippingMethodInterface
{
    public static function make(): self;
    public function getAllPoints(): array;
    public function clearAllPoints(): void;
    public function refreshAllPoints(): bool;
    public function loadRegions(): void;
    public function getPointsByRegion(string $region): array;
}
