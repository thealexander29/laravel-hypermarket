<?php

namespace App\Console\Commands\Delivery;

use App\Exceptions\Delivery\DeliveryUpdateStatusException;
use App\Models\Delivery;
use App\Services\DeliveryService;
use Exception;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('delivery:synchronize-status')]
#[Description('Синхронизировать статусы доставок')]
class SynchronizeStatusCommand extends Command
{
    /**
     * Execute the console command.
     * @throws \Throwable
     */
    public function handle(): void
    {
        $deliveries = DeliveryService::getToSynchronizeStatus();
        if ($deliveries->isEmpty()) {
            $this->info("Нет доставок для обновления статуса.");
            return;
        }
        foreach ($deliveries as $delivery) {
            $this->processDelivery($delivery);
        }
    }

    private function processDelivery(Delivery $delivery): void
    {
        try {
            DeliveryService::synchronizeStatus($delivery);
            $this->info("Статус доставки #{$delivery->id} заказа #{$delivery->order->id} обновлен.");
        } catch (DeliveryUpdateStatusException $exception) {
            $this->warn("Статус доставки #{$delivery->id} заказа #{$delivery->order->id} не обновлен: {$exception->getMessage()}");
        } catch (Exception $exception) {
            $this->error("Ошибка обновления статуса доставки #{$delivery->id} заказа #{$delivery->order->id}: {$exception->getMessage()}");
        }
    }
}
