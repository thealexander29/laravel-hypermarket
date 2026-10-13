<?php

namespace App\Console\Commands;

use App\Models\Cart;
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
        foreach (Cart::query()->whereNotNull('order_id')->get() as $cart) {
            $product = $cart->product;
            $cart->update([
                'article'   => $product->article,
                'title'     => $product->title,
                'price'     => $product->price,
                'old_price' => $product->old_price,
            ]);
        }
    }
}
