<?php

namespace App\Components\ShippingMethod;

use App\Components\Delivery\CDEKDelivery;
use App\Components\Delivery\DeliveryInterface;
use App\Components\Shipping\CDEKShipping;
use App\Components\Shipping\ShippingInterface;
use App\Enums\Delivery\CDEKShippingStatusEnum;
use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Models\Delivery;
use App\Models\Order;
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
    private const int SHIPPINGS_CACHE_TTL = 86_400;
    private const int TARIFF_LIST_CACHE_TTL = 86_400;
    private const int DELIVERY_CACHE_TTL = 3_600;
    private const string BEARER_TOKEN_CACHE_KEY = 'cdek:bearer_token';
    private const string ALL_SHIPPINGS_CACHE_KEY = 'cdek:all_shippings';
    private const string CITY_SHIPPINGS_CACHE_KEY_TEMPLATE = 'cdek:city_shippings:{city}';
    private const string CITIES_CACHE_KEY = 'cdek:cities';
    private const string TARIFF_LIST_CACHE_KEY_TEMPLATE = 'cdek:tariff_list:{code}';
    private const string DELIVERY_CACHE_KEY_TEMPLATE = 'cdek:delivery:{code}';
    private const string LOG_CHANNEL = 'shipping_CDEK';
    private static Client $client;

    public static function make(): self
    {
        self::$client = new Client();
        return app(self::class);
    }

    public static function getCode(): string
    {
        return ShippingMethodEnum::CDEK->value;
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
            'json' => [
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
            self::SHIPPINGS_CACHE_TTL,
            function () use ($city) {
                $allShippings = $this->getAllShippingsAsArray();
                return $allShippings[$city] ?? [];
            }
        );
    }

    protected function getAllShippingsAsArray(): array
    {
        return Cache::remember($this->getAllShippingsCacheKey(), self::SHIPPINGS_CACHE_TTL, function () {
            $allShippings = $this->loadAllShippingsAsArray();
            Cache::put($this->getCitiesCacheKey(), array_keys($allShippings), self::SHIPPINGS_CACHE_TTL);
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
            $shippings[$city][$point->uuid] = CDEKShipping::makeFromPoint($point);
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

    protected function getTariffList(ShippingInterface $shipping, int $weight): array
    {
        return Cache::remember(
            $this->getTariffListCacheKey($shipping, $weight),
            self::TARIFF_LIST_CACHE_TTL,
            function () use ($shipping, $weight) {
                return $this->loadTariffList($shipping, $weight);
            }
        );
    }

    private function getTariffListCacheKey(ShippingInterface $shipping, int $weight): string
    {
        return str_replace('{code}', md5(serialize([
            'uuid'   => $shipping->uuid,
            'weight' => $weight,
        ])), self::TARIFF_LIST_CACHE_KEY_TEMPLATE);
    }

    protected function loadTariffList(ShippingInterface $shipping, int $weight): array
    {
        try {
            $response = self::$client->post(config('cdek.app_upl') . '/v2/calculator/tarifflist', [
                'headers' => $this->getHeaders(),
                'json'    => $this->getTariffJson($shipping, $weight),
            ]);
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            return [];
        }
        $tariffList = json_decode($response->getBody()->getContents(), true);
        return $tariffList['tariff_codes'] ?? [];
    }

    private function getMinTariffCode(ShippingInterface $shipping, int $weight): ?string
    {
        $minTariffCode = null;
        $minDeliverySum = null;
        foreach ($this->getTariffList($shipping, $weight) as $tariff) {
            if (isset($tariff['delivery_sum']) === false) {
                continue;
            }
            if ($minDeliverySum === null || $tariff['delivery_sum'] < $minDeliverySum) {
                $minDeliverySum = $tariff['delivery_sum'];
                $minTariffCode = $tariff['tariff_code'];
            }
        }
        return $minTariffCode;
    }

    public function getDelivery(ShippingInterface $shipping, int $weight): ?DeliveryInterface
    {
        $delivery = $this->getDeliveryAsArray($shipping, $weight);
        return $delivery !== null ? new CDEKDelivery($delivery) : null;
    }

    protected function getDeliveryAsArray(ShippingInterface $shipping, int $weight): ?array
    {
        return Cache::remember(
            $this->getDeliveryCacheKey($shipping, $weight),
            self::DELIVERY_CACHE_TTL,
            function () use ($shipping, $weight) {
                return $this->loadDeliveryAsArray($shipping, $weight);
            }
        );
    }

    private function getDeliveryCacheKey(ShippingInterface $shipping, int $weight): string
    {
        return str_replace('{code}', md5(serialize([
            'uuid'   => $shipping->uuid,
            'weight' => $weight,
        ])), self::DELIVERY_CACHE_KEY_TEMPLATE);
    }

    protected function loadDeliveryAsArray(ShippingInterface $shipping, int $weight): ?array
    {
        return $this->loadDelivery($shipping, $weight)?->toArray();
    }

    protected function loadDelivery(ShippingInterface $shipping, int $weight): ?DeliveryInterface
    {
        $minTariffCode = $this->getMinTariffCode($shipping, $weight);
        if ($minTariffCode === null) {
            return null;
        }
        try {
            $response = self::$client->post(config('cdek.app_upl') . '/v2/calculator/tariff', [
                'headers' => $this->getHeaders(),
                'json'    => array_merge($this->getTariffJson($shipping, $weight), [
                    'tariff_code' => $minTariffCode,
                ]),
            ]);
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            return null;
        }
        $tariff = json_decode($response->getBody()->getContents());
        return empty($tariff) ? null : CDEKDelivery::makeFromTariff($tariff);
    }

    private function getTariffJson(ShippingInterface $shipping, int $weight): array
    {
        return [
            'shipment_point' => $shipping->uuid,
            'from_location'  => [
                'city'    => config('cdek.from_location.city'),
                'address' => config('cdek.from_location.address'),
            ],
            'to_location'    => [
                'city'      => $shipping->city,
                'address'   => $shipping->address,
                'latitude'  => $shipping->latitude,
                'longitude' => $shipping->longitude,
            ],
            'packages'       => [
                'weight' => $weight,
            ],
        ];
    }

    /**
     * @throws GuzzleException
     * @throws Exception
     */
    public function storeOrder(Order $order, Delivery $delivery): string
    {
        try {
            $shipping = CDEKShipping::makeFromDelivery($delivery);
            $minTariffCode = $this->getMinTariffCode($shipping, $order->total_weight);
            if ($minTariffCode === null) {
                throw new Exception('Нет доступных тарифов.');
            }
            return $this->sendStoreOrder([
                'number'                  => $this->getOrderNumber($order, $delivery),
                'tariff_code'             => $minTariffCode,
                'delivery_recipient_cost' => [
                    'value' => $order->need_to_pay_amount,
                ],
                'from_location'           => [
                    'city'    => config('cdek.from_location.city'),
                    'address' => config('cdek.from_location.address'),
                ],
                'delivery_point'          => $shipping->uuid,
                'recipient'               => $this->getOrderRecipient($order),
                'packages'                => $this->getOrderPackages($order, $delivery),
            ]);
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            throw new Exception('Ошибка при отправке заказа в службу доставки.');
        }
    }

    /**
     * @throws GuzzleException
     * @throws Exception
     */
    protected function sendStoreOrder(array $data): string
    {
        $response = self::$client->post(config('cdek.app_upl') . '/v2/orders', [
            'headers' => $this->getHeaders(),
            'json'    => $data,
        ]);
        $data = json_decode($response->getBody()->getContents());
        $orderUuid = $data?->entity?->uuid;
        if (empty($orderUuid)) {
            throw new Exception('Не удалось отправить заказ.');
        }
        return $orderUuid;
    }

    private function getOrderNumber(Order $order, Delivery $delivery): string
    {
        return str_replace(
            ['{order_id}', '{delivery_id}'],
            [$order->id, $delivery->id],
            config('cdek.order_template')
        );
    }

    private function getOrderRecipient(Order $order): array
    {
        return [
            'name'   => $order->contact->name,
            'email'  => $order->contact->email,
            'phones' => $this->getOrderRecipientPhones($order),
        ];
    }

    private function getOrderRecipientPhones(Order $order): array
    {
        $phones = [];
        foreach ($order->contacts as $contact) {
            $phones[] = ['number' => $contact->phone];
        }
        return $phones;
    }

    private function getOrderPackages(Order $order, Delivery $delivery): array
    {
        return [
            [
                'number' => $this->getOrderBoxNumber($order, $delivery),
                'weight' => $order->total_weight,
                'length' => 20,
                'width'  => 20,
                'height' => 20,
                'items'  => $this->getOrderItems($order),
            ],
        ];
    }

    private function getOrderBoxNumber(Order $order, Delivery $delivery): string
    {
        return str_replace(
            ['{order_id}', '{delivery_id}'],
            [$order->id, $delivery->id],
            config('cdek.order_box_template')
        );
    }

    private function getOrderItems(Order $order): array
    {
        $items = [];
        $needToPayAmount = $order->need_to_pay_amount;
        foreach ($order->carts as $cart) {
            $needToPayCartItem = min($needToPayAmount, $cart->price);
            $needToPayAmount -= $needToPayCartItem;
            $items[] = [
                'name'     => $cart->title,
                'ware_key' => $cart->article,
                'payment'  => [
                    'value'   => $needToPayCartItem,
                    'vat_sum' => 0,
                ],
                'weight'   => $cart->weight,
                'amount'   => $cart->quantity,
                'cost'     => $cart->price,
            ];
        }
        return $items;
    }

    public function getShippingStatus(Delivery $delivery): ShippingStatusEnum
    {
        $externalOrder = $this->getOrder($delivery);
        $externalStatus = $externalOrder?->entity?->statuses[0]?->code ?? null;
        return $externalStatus ? $this->convertStatus($externalStatus) : ShippingStatusEnum::INVALIDED;
    }

    protected function getOrder(Delivery $delivery): ?stdClass
    {
        try {
            $response = self::$client->get(
                config('cdek.app_upl') . "/v2/orders/{$delivery->shipping_order_uuid}",
                [
                    'headers' => $this->getHeaders(),
                ]
            );
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            return null;
        }
        return json_decode($response->getBody()->getContents());
    }

    private function convertStatus(string $externalStatus): ShippingStatusEnum
    {
        return CDEKShippingStatusEnum::valueMap()[$externalStatus] ?? ShippingStatusEnum::INVALIDED;
    }
}
