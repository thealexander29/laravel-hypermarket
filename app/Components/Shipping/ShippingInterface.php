<?php

namespace App\Components\Shipping;

use App\Models\Warehouse;

interface ShippingInterface
{
    public function getWarehouse(): ?Warehouse;
}
