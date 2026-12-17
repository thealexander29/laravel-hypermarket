<?php

namespace App\Console\Commands;

use App\Enums\Delivery\ShippingStatusEnum;
use App\Models\Delivery;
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
        $deliveries = Delivery::query()->where('status', ShippingStatusEnum::SENT->value)->get();
        foreach ($deliveries as $delivery) {
            $delivery->update([
                'status' => ShippingStatusEnum::CREATED->value,
            ]);
        }
    }
}
