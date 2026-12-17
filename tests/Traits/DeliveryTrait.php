<?php

namespace Tests\Traits;

use App\Components\ShippingMethod\CDEK;
use App\Enums\Delivery\CDEKShippingStatusEnum;
use App\Models\Warehouse;
use Mockery\MockInterface;
use stdClass;

trait DeliveryTrait
{
    protected function makeCDEKOrderWithStatus(CDEKShippingStatusEnum $shippingStatusEnum): stdClass
    {
        $cdekOrder = new stdClass();
        $cdekEntity = new stdClass();
        $cdekStatus = new stdClass();
        $cdekStatus->code = $shippingStatusEnum->value;
        $cdekEntity->statuses = [
            $cdekStatus,
        ];
        $cdekOrder->entity = $cdekEntity;
        return $cdekOrder;
    }
}
