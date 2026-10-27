<?php

namespace App\Console\Commands\Region;

use App\Services\RegionService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('region:load')]
#[Description('Загрузить список регионов')]
class LoadCommand extends Command
{
    /**
     * Execute the console command.
     * @throws \Throwable
     */
    public function handle(): void
    {
        if (RegionService::load()) {
            $this->info('Регионы успешно загружены.');
        } else {
            $this->error('Ошибка загрузки регионов.');
        }
    }
}
