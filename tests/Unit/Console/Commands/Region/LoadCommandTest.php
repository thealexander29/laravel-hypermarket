<?php

namespace Tests\Unit\Console\Commands\Region;

use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\Region;
use App\Models\ShippingMethod;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\ShippingTrait;

class LoadCommandTest extends TestCase
{
    use ShippingTrait;
    use RefreshDatabase;
    protected const string COMMAND_NAME = 'region:load';

    public function test_a_shipping_method_cdek_load_points_command_can_be_ran(): void
    {
        ShippingMethod::factory()->create(['code' => ShippingMethodEnum::CDEK->value]);
        Warehouse::factory()->create(['city' => 'Москва']);
        $this->mockCDEKShippings();
        $this->artisan(self::COMMAND_NAME)
            ->expectsOutput('Регионы успешно загружены.')
            ->assertExitCode(0);
        $regions = Region::all();
        foreach ($this->makeCDEKShippings() as $city => $cityShippings) {
            $this->assertTrue($regions->where('city', $city)->isNotEmpty());
        }
    }
}
