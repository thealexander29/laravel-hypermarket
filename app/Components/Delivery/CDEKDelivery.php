<?php

namespace App\Components\Delivery;

use stdClass;

class CDEKDelivery extends AbstractDelivery implements DeliveryInterface
{
    public static function makeFromTariff(stdClass $tariff): CDEKDelivery
    {
        return new self([
            'min'      => $tariff->calendar_min,
            'max'      => $tariff->calendar_max,
            'cost'     => $tariff->total_sum,
        ]);
    }
}
