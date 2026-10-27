<?php

namespace App\Console\Commands\ShippingMethod\CDEK;

use App\Components\ShippingMethod\CDEK;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('shipping-method:cdek:load-points')]
#[Description('Загрузить список точек СДЭК')]
class LoadPointsCommand extends Command
{
    /**
     * Execute the console command.
     * @throws \Throwable
     */
    public function handle(): void
    {
        if (CDEK::make()->refreshAllPoints()) {
            $this->info('Точки СДЭК успешно загружены.');
        } else {
            $this->error('Не удалось загрузить список точек СДЭК.');
        }
    }
}
