<?php

namespace App\Console\Commands;

use App\Components\ShippingMethod\CDEK;
use App\Components\ShippingMethod\Pickup;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('go')]
#[Description('Command description')]
class GoCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $cdek = CDEK::make();
        $shippings = $cdek->getCityShippings('Челябинск');
        $shipping = $shippings[0];
        dd($cdek->getTariff($shipping, 1000));
    }
}
