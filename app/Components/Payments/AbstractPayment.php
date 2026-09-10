<?php

namespace App\Components\Payments;

abstract class AbstractPayment implements PaymentInterface
{
    public string $uuid;
    public string $status;
    public float $amount;
    public string $currency;
    public string $confirmation_url;

    public function __construct(array $data)
    {
        $this->uuid = $data['uuid'];
        $this->status = $data['status'];
        $this->amount = $data['amount'];
        $this->currency = $data['currency'];
        $this->confirmation_url = $data['confirmation_url'];
    }
}
