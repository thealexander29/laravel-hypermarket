<?php

namespace Tests\Unit\Console\Commands\Region;

use App\Components\ShippingMethod\CDEK;
use App\Models\Region;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;
use Tests\Traits\ShippingTrait;

class LoadCommandTest extends TestCase
{
    use ShippingTrait;
    use RefreshDatabase;
    protected const string COMMAND_NAME = 'region:load';

    public function test_a_shipping_method_cdek_load_points_command_can_be_ran(): void
    {
        $allPoints = $this->makeAllPoints();
        $this->partialMock(CDEK::class, function (MockInterface $mock) use ($allPoints) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadAllPointsAsArray')->once()->andReturn($allPoints);
        });
        $this->artisan(self::COMMAND_NAME)
            ->expectsOutput('Регионы успешно загружены.')
            ->assertExitCode(0);
        $regions = Region::all();
        foreach ($allPoints as $city => $cityPoints) {
            $this->assertTrue($regions->where('city', $city)->isNotEmpty());
        }
    }
}
