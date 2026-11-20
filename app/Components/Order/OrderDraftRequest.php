<?php

namespace App\Components\Order;

class OrderDraftRequest
{
    public ?int $shippingMethodId = null;
    public ?string $shippingUuid = null;
    public ?int $paymentMethodId = null;

    public function __construct(array $data)
    {
        $this->shippingMethodId = $data['shipping_method_id'] ?? null;
        $this->shippingUuid = $data['shipping_uuid'] ?? null;
        $this->paymentMethodId = $data['payment_method_id'] ?? null;
    }
}
