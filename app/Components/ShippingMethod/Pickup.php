<?php

namespace App\Components\ShippingMethod;

use App\Components\Delivery\DeliveryInterface;
use App\Components\Delivery\PickupDelivery;
use App\Components\Shipping\PickupShipping;
use App\Components\Shipping\ShippingInterface;
use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\Delivery;
use App\Models\Region;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Cache;

class Pickup extends AbstractShippingMethod implements ShippingMethodInterface
{
    private const int CACHE_TTL = 86_400;
    private const string ALL_SHIPPINGS_CACHE_KEY = 'pickup:all_shippings';
    private const string CITY_SHIPPINGS_CACHE_KEY_TEMPLATE = 'pickup:city_shippings:{city}';
    private const string WAREHOUSE_CACHE_KEY_TEMPLATE = 'pickup:warehouse:{uuid}';
    private const string CITIES_CACHE_KEY = 'pickup:cities';

    public static function make(): self
    {
        return app(self::class);
    }

    public static function getCode(): string
    {
        return ShippingMethodEnum::PICKUP->value;
    }

    private function getAllShippingsCacheKey(): string
    {
        return self::ALL_SHIPPINGS_CACHE_KEY;
    }

    private function getCityShippingsCacheKey(string $city): string
    {
        return str_replace('{city}', $city, self::CITY_SHIPPINGS_CACHE_KEY_TEMPLATE);
    }

    private function getWarehouseCacheKey(string $uuid): string
    {
        return str_replace('{uuid}', $uuid, self::WAREHOUSE_CACHE_KEY_TEMPLATE);
    }

    private function getCitiesCacheKey(): string
    {
        return self::CITIES_CACHE_KEY;
    }

    public function getAllShippings(): array
    {
        $allShippings = [];
        foreach ($this->getAllShippingsAsArray() as $city => $cityShippings) {
            foreach ($cityShippings as $key => $shipping) {
                $allShippings[$city][$key] = new PickupShipping($shipping);
            }
        }
        return $allShippings;
    }

    public function getCityShippings(string $city): array
    {
        $cityShippings = [];
        foreach ($this->getCityShippingsAsArray($city) as $key => $shipping) {
            $cityShippings[$key] = new PickupShipping($shipping);
        }
        return $cityShippings;
    }

    protected function getCityShippingsAsArray(string $city): array
    {
        return Cache::remember(
            $this->getCityShippingsCacheKey($city),
            self::CACHE_TTL,
            function () use ($city) {
                $allShippings = $this->getAllShippingsAsArray();
                return $allShippings[$city] ?? [];
            }
        );
    }

    protected function getAllShippingsAsArray(): array
    {
        return Cache::remember($this->getAllShippingsCacheKey(), self::CACHE_TTL, function () {
            $allShippings = $this->loadAllShippingsAsArray();
            Cache::put($this->getCitiesCacheKey(), array_keys($allShippings), self::CACHE_TTL);
            return $allShippings;
        });
    }

    protected function loadAllShippingsAsArray(): array
    {
        $allShippings = [];
        foreach ($this->loadAllShippings() as $city => $cityShippings) {
            foreach ($cityShippings as $key => $shipping) {
                $allShippings[$city][$key] = $shipping->toArray();
            }
        }
        return $allShippings;
    }

    protected function loadAllShippings(): array
    {
        $shippings = [];
        foreach (Warehouse::all() as $warehouse) {
            $shippings[$warehouse->city][$warehouse->uuid] = PickupShipping::makeFromWarehouse($warehouse);
        }
        return $shippings;
    }

    private function clearAllShippings(): void
    {
        foreach (Cache::get($this->getCitiesCacheKey(), []) as $city) {
            Cache::forget($this->getCityShippingsCacheKey($city));
        }
        Cache::forget($this->getAllShippingsCacheKey());
        Cache::forget($this->getCitiesCacheKey());
    }

    public function refreshAllShippings(): bool
    {
        $this->clearAllShippings();
        return count($this->getAllShippings()) > 0;
    }

    public function loadRegions(): void
    {
        foreach ($this->getAllShippings() as $city => $cityShippings) {
            /** @var PickupShipping $cityShipping */
            $cityShipping = reset($cityShippings);
            Region::query()->updateOrCreate(['city' => $city], [
                'region' => trim($cityShipping->region),
                'city'   => $city,
                'sort'   => -1000 * count($cityShippings),
            ]);
        }
    }

    public function getDelivery(ShippingInterface $shipping, int $weight): ?DeliveryInterface
    {
        $warehouse = $this->getWarehouse($shipping);
        return $warehouse ? PickupDelivery::makeFromWarehouse($warehouse) : null;
    }

    private function getWarehouse(ShippingInterface $shipping): ?Warehouse
    {
        return Warehouse::query()->where(['uuid' => $shipping->uuid])->first();
    }
}
