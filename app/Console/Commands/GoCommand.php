<?php

namespace App\Console\Commands;

use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Models\PaymentMethod;
use App\Models\Transaction;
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
        //
    }
}
