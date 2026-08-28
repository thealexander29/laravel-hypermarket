<?php

namespace App\Components;

use YooKassa\Request\Payments\CreatePaymentResponse;

class Payment
{
    public string $uuid;
    public float $amount;
    public string $url;

    private function __construct(array $data)
    {
        $this->uuid = $data['uuid'];
        $this->amount = $data['amount'];
        $this->url = $data['url'];
    }

    public static function makeFromYookassa(CreatePaymentResponse $yookassaPayment): Payment
    {
        return new self([
            'uuid'   => $yookassaPayment->id,
            'amount' => $yookassaPayment->amount->value,
            'url'    => $yookassaPayment->confirmation->confirmation_url,
        ]);
    }
}
