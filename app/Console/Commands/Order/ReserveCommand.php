<?php

namespace App\Console\Commands\Order;

use App\Services\OrderService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('order:reserve')]
#[Description('Зарезервировать заказы')]
class ReserveCommand extends Command
{
    /**
     * Execute the console command.
     * @throws \Throwable
     */
    public function handle(): void
    {
        $orders = OrderService::getToReserve();
        foreach ($orders as $order) {
            if (OrderService::reserve($order)) {
                $this->info("Заказ #{$order->id} зарезервирован.");
            } else {
                $this->error("Заказ #{$order->id} не зарезервирован.");
            }
        }
    }
}
