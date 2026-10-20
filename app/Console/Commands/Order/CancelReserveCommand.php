<?php

namespace App\Console\Commands\Order;

use App\Services\OrderService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('order:cancel-reserve')]
#[Description('Отменить резервирование заказов')]
class CancelReserveCommand extends Command
{
    /**
     * Execute the console command.
     * @throws \Throwable
     */
    public function handle(): void
    {
        $orders = OrderService::getToCancelReserve();
        foreach ($orders as $order) {
            if (OrderService::cancelReserve($order)) {
                $this->info("Заказ #{$order->id} не зарезервирован.");
            } else {
                $this->error("Заказ #{$order->id} зарезервирован.");
            }
        }
    }
}
