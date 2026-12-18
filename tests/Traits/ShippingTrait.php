<?php

namespace Tests\Traits;

use App\Components\ShippingMethod\CDEK;
use App\Models\Warehouse;
use Mockery\MockInterface;

trait ShippingTrait
{
    protected function mockCDEKShippings(): void
    {
        $this->partialMock(CDEK::class, function (MockInterface $mock) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadAllShippingsAsArray')
                ->once()
                ->andReturn($this->makeCDEKShippings());
        });
    }
    protected function mockCDEKDelivery(): void
    {
        $this->partialMock(CDEK::class, function (MockInterface $mock) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadDeliveryAsArray')
                ->once()
                ->andReturn($this->makeCdekDelivery());
        });
    }

    protected function makeCDEKShippings(): array
    {
        return $this->makeCustomShippings();
    }

    protected function makeCustomShippings(): array
    {
        return [
            'Москва'          => [
                'test-msk-1' => [
                    'uuid'    => 'test-msk-1',
                    'name'    => 'Test point msk 1',
                    'region'  => 'Test region msk 1',
                    'city'    => 'Test city msk 1',
                    'address' => 'Test address msk 1',
                ],
                'test-msk-2' => [
                    'uuid'    => 'test-msk-2',
                    'name'    => 'Test point msk 2',
                    'region'  => 'Test region msk 2',
                    'city'    => 'Test city msk 2',
                    'address' => 'Test address msk 2',
                ],
            ],
            'Санкт-Петербург' => [
                'test-spb-1' => [
                    'uuid'    => 'test-spb-1',
                    'name'    => 'Test point spb 1',
                    'region'  => 'Test region spb 1',
                    'city'    => 'Test city spb 1',
                    'address' => 'Test address spb 1',
                ],
                'test-spb-2' => [
                    'uuid'    => 'test-spb-2',
                    'name'    => 'Test point spb 2',
                    'region'  => 'Test region spb 2',
                    'city'    => 'Test city spb 2',
                    'address' => 'Test address spb 2',
                ],
            ],
        ];
    }

    protected function makeCdekTariffs(): array
    {
        return [
            [
                'tariff_code'  => 'test-1',
                'delivery_sum' => 120,
            ],
            [
                'tariff_code'  => 'test-2',
                'delivery_sum' => 100,
            ],
            [
                'tariff_code'  => 'test-3',
                'delivery_sum' => 150,
            ],
        ];
    }

    protected function makeCdekDelivery(): array
    {
        return [
            'min'  => 1,
            'max'  => 2,
            'cost' => 120,
        ];
    }
}
