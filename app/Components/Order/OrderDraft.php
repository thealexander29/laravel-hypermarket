<?php

namespace App\Components\Order;

use App\Components\Delivery\DeliveryInterface;
use App\Components\PaymentMethod\AllPaymentMethods;
use App\Components\PaymentMethod\PaymentMethodInterface;
use App\Components\Shipping\ShippingInterface;
use App\Components\ShippingMethod\AllShippingMethods;
use App\Components\ShippingMethod\ShippingMethodInterface;
use App\Models\PaymentMethod;
use App\Models\ShippingMethod;
use App\Services\PaymentMethodService;
use App\Services\ShippingMethodService;
use Illuminate\Support\Collection;

class OrderDraft implements OrderDraftInterface
{
    private OrderDraftRequest $request;
    private Collection $carts;
    private ?string $city = null;
    private ?int $weight = null;
    private Collection $shippingMethods;
    private Collection $paymentMethods;
    private ?ShippingMethod $shippingMethod = null;
    private ?ShippingMethodInterface $shippingMethodComponent = null;
    private ?ShippingInterface $shipping = null;
    private ?DeliveryInterface $delivery = null;
    private ?PaymentMethod $paymentMethod = null;
    private ?PaymentMethodInterface $paymentMethodComponent = null;

    public function __construct(array $data)
    {
        $this->initRequest($data);
        $this->initCarts();
        $this->initCity();
        $this->initWeight();
        $this->initShippingMethods();
        $this->initShippingMethod();
        $this->initShipping();
        $this->initDelivery();
        $this->initPaymentMethods();
        $this->initPaymentMethod();
    }

    private function initRequest(array $data): void
    {
        $this->request = new OrderDraftRequest($data);
    }

    private function initCarts(): void
    {
        $this->carts = auth()->user()->carts;
    }

    private function initCity(): void
    {
        $this->city = auth()->user()->region?->city ?? null;
    }

    private function initWeight(): void
    {
        $this->weight = auth()->user()->carts_total_weight ?? null;
    }

    private function initShippingMethods(): void
    {
        if (empty($this->carts)) {
            $this->shippingMethods = collect();
            return;
        }
        $shippingMethods = AllShippingMethods::getAll();
        $this->shippingMethods = ShippingMethodService::getByCodes(array_keys($shippingMethods));
    }

    private function initShippingMethod(): void
    {
        if ($this->request->shippingMethodId === null || empty($this->shippingMethods)) {
            return;
        }
        $this->shippingMethod = $this->shippingMethods->find($this->request->shippingMethodId);
        if ($this->shippingMethod === null) {
            return;
        }
        $this->shippingMethodComponent = AllShippingMethods::getByCode($this->shippingMethod->code);
    }

    private function initShipping(): void
    {
        if ($this->city === null
            || $this->shippingMethodComponent === null
            || $this->request->shippingUuid === null
        ) {
            return;
        }
        $this->shipping = $this->shippingMethodComponent->getAllShippings()[$this->city][$this->request->shippingUuid] ?? null;
    }

    private function initDelivery(): void
    {
        if ($this->shippingMethodComponent === null
            || $this->shipping === null
            || $this->weight === null
        ) {
            return;
        }
        $this->delivery = $this->shippingMethodComponent->getDelivery($this->shipping, $this->weight);
    }

    private function initPaymentMethods(): void
    {
        if ($this->shippingMethodComponent === null && $this->shipping === null) {
            $this->paymentMethods = collect();
            return;
        }
        $paymentMethods = [];
        foreach (AllPaymentMethods::getAll() as $code => $paymentMethod) {
            if ($paymentMethod->isPostpay() && $this->shippingMethodComponent->isEnabledPostpay()
                || $paymentMethod->isPrepay() && $this->shippingMethodComponent->isEnabledPrepay()
            ) {
                $paymentMethods[$code] = $paymentMethod;
            }
        }
        $this->paymentMethods = PaymentMethodService::getByCodes(array_keys($paymentMethods));
    }

    private function initPaymentMethod(): void
    {
        if ($this->request->paymentMethodId === null || empty($this->paymentMethods)) {
            return;
        }
        $this->paymentMethod = $this->paymentMethods->find($this->request->paymentMethodId);
        if ($this->paymentMethod === null) {
            return;
        }
        $this->paymentMethodComponent = AllPaymentMethods::getByCode($this->paymentMethod->code);
    }

    public function getShippingMethods(): Collection
    {
        return $this->shippingMethods;
    }

    public function getShippingMethod(): ?ShippingMethod
    {
        return $this->shippingMethod;
    }

    public function getShipping(): ?ShippingInterface
    {
        return $this->shipping;
    }

    public function getDelivery(): ?DeliveryInterface
    {
        return $this->delivery;
    }

    public function getPaymentMethods(): Collection
    {
        return $this->paymentMethods;
    }

    public function getPaymentMethod(): ?PaymentMethod
    {
        return $this->paymentMethod;
    }

    public function getTotalSum(): float
    {
        return $this->getCartsTotalSum() + $this->getDeliveryCost();
    }

    private function getCartsTotalSum(): float
    {
        return auth()->user()->carts_total_sum;
    }

    private function getDeliveryCost(): float
    {
        return $this->delivery?->cost ?? 0;
    }
}
