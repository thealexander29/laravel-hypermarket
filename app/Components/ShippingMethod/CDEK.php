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
    private const string ALL_POINTS_CACHE_KEY = 'cdek:all_points';
    private const string CITY_POINTS_CACHE_KEY_TEMPLATE = 'cdek:city_points:{city}';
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

    private function getAllPointsCacheKey(): string
    {
        return self::ALL_POINTS_CACHE_KEY;
    }

    private function getCityPointsCacheKey(string $city): string
    {
        return str_replace('{city}', $city, self::CITY_POINTS_CACHE_KEY_TEMPLATE);
    }

    private function getCitiesCacheKey(): string
    {
        return self::CITIES_CACHE_KEY;
    }

    public function getAllPoints(): array
    {
        $allPoints = [];
        foreach ($this->getAllPointsAsArray() as $city => $cityPoints) {
            foreach ($cityPoints as $key => $point) {
                $allPoints[$city][$key] = new CDEKShipping($point);
            }
        }
        return $allPoints;
    }

    public function getCityPoints(string $city): array
    {
        $cityPoints = [];
        foreach ($this->getCityPointsAsArray($city) as $key => $point) {
            $cityPoints[$key] = new CDEKShipping($point);
        }
        return $cityPoints;
    }

    protected function getCityPointsAsArray(string $city): array
    {
        return Cache::remember(
            $this->getCityPointsCacheKey($city),
            self::RESPONSE_CACHE_TTL,
            function () use ($city) {
                $allPoints = $this->getAllPointsAsArray();
                return $allPoints[$city] ?? [];
            }
        );
    }

    protected function getAllPointsAsArray(): array
    {
        return Cache::remember($this->getAllPointsCacheKey(), self::RESPONSE_CACHE_TTL, function () {
            $allPoints = $this->loadAllPointsAsArray();
            Cache::put($this->getCitiesCacheKey(), array_keys($allPoints), self::RESPONSE_CACHE_TTL);
            return $allPoints;
        });
    }

    protected function loadAllPointsAsArray(): array
    {
        $allPoints = [];
        foreach ($this->loadAllPoints() as $city => $cityPoints) {
            foreach ($cityPoints as $key => $point) {
                $allPoints[$city][$key] = $point->toArray();
            }
        }
        return $allPoints;
    }

    protected function loadAllPoints(): array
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
        $points = [];
        foreach (json_decode($response->getBody()->getContents()) as $point) {
            if ($this->isValidPoint($point) === false) {
                continue;
            }
            $city = trim($point->location->city);
            $points[$city][] = CDEKShipping::makeFromPoint($point);
        }
        return $points;
    }

    private function isValidPoint(stdClass $point): bool
    {
        return empty($point->location->address) === false && empty(trim($point->location->city)) === false;
    }

    private function clearAllPoints(): void
    {
        foreach (Cache::get($this->getCitiesCacheKey(), []) as $city) {
            Cache::forget($this->getCityPointsCacheKey($city));
        }
        Cache::forget($this->getAllPointsCacheKey());
    }

    public function refreshAllPoints(): bool
    {
        $this->clearAllPoints();
        return count($this->getAllPoints()) > 0;
    }

    public function loadRegions(): void
    {
        foreach ($this->getAllPoints() as $city => $cityPoints) {
            /** @var CDEKShipping $cityPoint */
            $cityPoint = reset($cityPoints);
            Region::query()->updateOrCreate(['city' => $city], [
                'region' => trim($cityPoint->region),
                'city'   => $city,
                'sort'   => -1 * count($cityPoints),
            ]);
        }
    }
}
