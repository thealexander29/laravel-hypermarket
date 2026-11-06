<?php

namespace App\Console\Commands\ShippingMethod;

use App\Services\ShippingMethodService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('shipping-method:load')]
#[Description('Загрузить список доставок')]
class LoadCommand extends Command
{
    /**
     * Execute the console command.
     * @throws \Throwable
     */
    public function handle(): void
    {
        if (ShippingMethodService::load()) {
            $this->info('Доставки успешно загружены.');
        } else {
            $this->error('Не удалось загрузить список доставок.');
        }
    }
}
