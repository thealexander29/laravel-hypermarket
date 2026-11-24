<?php

namespace App\Components\Shipping;

use App\Models\Warehouse;

class PickupShipping extends AbstractShipping implements ShippingInterface
{
    public static function makeFromWarehouse(Warehouse $warehouse): PickupShipping
    {
        return new self([
            'uuid'      => $warehouse->uuid,
            'name'      => $warehouse->title,
            'region'    => $warehouse->region,
            'city'      => $warehouse->city,
            'address'   => $warehouse->address,
            'latitude'  => $warehouse->latitude ?? null,
            'longitude' => $warehouse->longitude ?? null,
            'phone'     => $warehouse->phone ?? null,
            'comment'   => $warehouse->comment ?? null,
        ]);
    }

    public function getWarehouse(): ?Warehouse
    {
        return Warehouse::query()->where('uuid', $this->uuid)->first();
    }
}
