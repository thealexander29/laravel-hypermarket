<?php

namespace App\Console\Commands;

use App\Models\Contact;
use App\Models\Order;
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
        $contacts = Contact::all();
        $orders = Order::query()->whereNotIn('id', $contacts->pluck('order_id')->toArray())->get();
        foreach ($orders as $order) {
            if (empty($order->user->phone)) {
                continue;
            }
            $order->contacts()->create([
                'name'  => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone,
            ]);
            dump("Contact for order #{$order->id} has been created");
        }
    }
}
