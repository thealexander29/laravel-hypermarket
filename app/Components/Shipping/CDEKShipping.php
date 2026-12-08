<?php

namespace App\Components\Shipping;

use App\Models\Delivery;
use App\Models\Warehouse;
use stdClass;

class CDEKShipping extends AbstractShipping implements ShippingInterface
{
    public static function makeFromPoint(stdClass $point): CDEKShipping
    {
        return new self([
            'uuid'      => $point->uuid,
            'name'      => $point->name ?? $point->location->address,
            'region'    => $point->location->region,
            'city'      => $point->location->city,
            'address'   => $point->location->address,
            'latitude'  => $point->location->latitude ?? null,
            'longitude' => $point->location->longitude ?? null,
            'phone'     => $point->phones[0]->number ?? null,
            'comment'   => $point->address_comment ?? null,
        ]);
    }

    public static function makeFromDelivery(Delivery $delivery): CDEKShipping
    {
        return new self([
            'uuid'      => $delivery->shipping_uuid,
            'name'      => $delivery->shipping_name,
            'region'    => $delivery->region,
            'city'      => $delivery->city,
            'address'   => $delivery->address,
            'latitude'  => $delivery->latitude ?? null,
            'longitude' => $delivery->longitude ?? null,
            'phone'     => $delivery->phone ?? null,
            'comment'   => $delivery->comment ?? null,
        ]);
    }

    public function getWarehouse(): ?Warehouse
    {
        return Warehouse::query()->where('uuid', config('cdek.warehouse_uuid'))->first();
    }
}
