<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Enums\Role\RoleEnum;
use App\Models\PaymentMethod;
use App\Models\Role;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedAdminUser();
        $this->seedShippingMethods();
        $this->seedPaymentMethods();
    }

    private function seedAdminUser(): void
    {
        $email = 'admin@admin.ru';
        $user = User::query()->firstOrCreate(['email' => $email], [
            'name'     => 'Администратор',
            'email'    => $email,
            'password' => Hash::make('123123123'),
        ]);
        $role = Role::query()->firstOrCreate(['title' => RoleEnum::ADMIN->value]);
        $user->roles()->sync($role->id);
    }

    private function seedShippingMethods(): void
    {
        foreach (ShippingMethodEnum::cases() as $key => $case) {
            ShippingMethod::query()->firstOrCreate(['code' => $case->value], [
                'title'      => ShippingMethodEnum::titles()[$case->value],
                'code'       => $case->value,
                'is_default' => $key === 0,
            ]);
        }
    }

    private function seedPaymentMethods(): void
    {
        foreach (PaymentMethodEnum::cases() as $key => $case) {
            PaymentMethod::query()->firstOrCreate(['code' => $case->value], [
                'title'      => PaymentMethodEnum::titles()[$case->value],
                'code'       => $case->value,
                'is_default' => $key === 0,
            ]);
        }
    }
}
