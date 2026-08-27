<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use YooKassa\Client;

#[Signature('go')]
#[Description('Command description')]
class GoCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $client = new Client();
        $client->setAuth(config('yookassa.shop_id'), config('yookassa.key'));
        $payment = $client->createPayment([
            'amount'       => [
                'value'    => 100.0,
                'currency' => 'RUB',
            ],
            'confirmation' => [
                'type'       => 'redirect',
                'return_url' => uri('categories'),
            ],
            'capture'      => true,
            'description'  => 'Заказ №1',
        ], uniqid('', true));
        dd($payment->confirmation->confirmation_url);
    }
}
