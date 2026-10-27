<?php

namespace Tests\Unit\Console\Commands\ShippingMethod\CDEK;

use App\Components\ShippingMethod\CDEK;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;
use Tests\TestCase;
use Tests\Traits\ShippingTrait;

class LoadPointsCommandTest extends TestCase
{
    use ShippingTrait;
    use RefreshDatabase;
    protected const string COMMAND_NAME = 'shipping-method:cdek:load-points';
    protected const string ALL_POINTS_CACHE_KEY = 'cdek:all_points';

    public function test_a_shipping_method_cdek_load_points_command_can_be_ran(): void
    {
        $allPoints = $this->makeAllPoints();
        $this->partialMock(CDEK::class, function (MockInterface $mock) use ($allPoints) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadAllPointsAsArray')->once()->andReturn($allPoints);
        });
        $this->artisan(self::COMMAND_NAME)
            ->expectsOutput('Точки СДЭК успешно загружены.')
            ->assertExitCode(0);
        $this->assertEquals($allPoints, Cache::get(self::ALL_POINTS_CACHE_KEY));
    }
}
