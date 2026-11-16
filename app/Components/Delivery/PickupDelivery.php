<?php

namespace App\Components\Delivery;

use App\Models\Warehouse;

class PickupDelivery extends AbstractDelivery implements DeliveryInterface
{
    public static function makeFromWarehouse(Warehouse $warehouse): PickupDelivery
    {
        $term = $warehouse->term;
        return new self([
            'min'  => $term,
            'max'  => $term,
            'cost' => 0,
        ]);
    }
}
