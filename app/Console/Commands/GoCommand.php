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
        $yookassaPaymentMethod = PaymentMethod::query()->where(
            'code',
            PaymentMethodEnum::YOOKASSA->value
        )->first();
        $transactions = Transaction::all();
        foreach ($transactions as $transaction) {
            $transaction->update([
                'payment_method_id' => $yookassaPaymentMethod->id,
            ]);
        }
    }
}
