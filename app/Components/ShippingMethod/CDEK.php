<?php

namespace App\Components\ShippingMethod;

use App\Components\Shipping\CDEKShipping;
use App\Models\Region;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use stdClass;

class CDEK extends AbstractShippingMethod implements ShippingMethodInterface
{
    private const int TOKEN_CACHE_TTL = 3_600;
    private const int RESPONSE_CACHE_TTL = 86_400;
    private const string BEARER_TOKEN_CACHE_KEY = 'cdek:bearer_token';
    private const string ALL_SHIPPINGS_CACHE_KEY = 'cdek:all_shippings';
    private const string CITY_SHIPPINGS_CACHE_KEY_TEMPLATE = 'cdek:city_shippings:{city}';
    private const string CITIES_CACHE_KEY = 'cdek:cities';
    private const string LOG_CHANNEL = 'shipping_CDEK';
    private static Client $client;

    public static function make(): self
    {
        self::$client = new Client();
        return app(self::class);
    }

    private function getHeaders(): array
    {
        return [
            'Authorization' => "Bearer {$this->getBearerToken()}",
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
        ];
    }

    private function getBearerToken(): string
    {
        return Cache::remember(self::BEARER_TOKEN_CACHE_KEY, self::TOKEN_CACHE_TTL, function () {
            return $this->loadBearerToken();
        });
    }

    /**
     * @throws GuzzleException
     */
    private function loadBearerToken(): string
    {
        $response = self::$client->post(config('cdek.app_upl') . '/v2/oauth/token', [
            'json'=> [
                'grant_type'    => config('cdek.grant_type'),
                'client_id'     => config('cdek.client_id'),
                'client_secret' => config('cdek.client_secret'),
            ],
        ]);
        $data = json_decode($response->getBody()->getContents());
        return $data->access_token;
    }

    private function getAllShippingsCacheKey(): string
    {
        return self::ALL_SHIPPINGS_CACHE_KEY;
    }

    private function getCityShippingsCacheKey(string $city): string
    {
        return str_replace('{city}', $city, self::CITY_SHIPPINGS_CACHE_KEY_TEMPLATE);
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
                $allShippings[$city][$key] = new CDEKShipping($shipping);
            }
        }
        return $allShippings;
    }

    public function getCityShippings(string $city): array
    {
        $cityShippings = [];
        foreach ($this->getCityShippingsAsArray($city) as $key => $shipping) {
            $cityShippings[$key] = new CDEKShipping($shipping);
        }
        return $cityShippings;
    }

    protected function getCityShippingsAsArray(string $city): array
    {
        return Cache::remember(
            $this->getCityShippingsCacheKey($city),
            self::RESPONSE_CACHE_TTL,
            function () use ($city) {
                $allShippings = $this->getAllShippingsAsArray();
                return $allShippings[$city] ?? [];
            }
        );
    }

    protected function getAllShippingsAsArray(): array
    {
        return Cache::remember($this->getAllShippingsCacheKey(), self::RESPONSE_CACHE_TTL, function () {
            $allShippings = $this->loadAllShippingsAsArray();
            Cache::put($this->getCitiesCacheKey(), array_keys($allShippings), self::RESPONSE_CACHE_TTL);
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
        try {
            $response = self::$client->get(config('cdek.app_upl') . '/v2/deliverypoints', [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            return [];
        }
        $shippings = [];
        foreach (json_decode($response->getBody()->getContents()) as $point) {
            if ($this->isValidPoint($point) === false) {
                continue;
            }
            $city = trim($point->location->city);
            $shippings[$city][] = CDEKShipping::makeFromPoint($point);
        }
        return $shippings;
    }

    private function isValidPoint(stdClass $point): bool
    {
        return empty($point->location->address) === false && empty(trim($point->location->city)) === false;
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
            /** @var CDEKShipping $cityShipping */
            $cityShipping = reset($cityShippings);
            Region::query()->updateOrCreate(['city' => $city], [
                'region' => trim($cityShipping->region),
                'city'   => $city,
                'sort'   => -1 * count($cityShippings),
            ]);
        }
    }
}
