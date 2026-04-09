<?php

namespace Webprog\Shop\Services;

use Webprog\Shop\Services\GeoServices\Contracts\GeoServiceInterface;
use Webprog\Shop\Services\GeoServices\HaversineService;
use Webprog\Shop\Services\GeoServices\OpenRouteService;
use Webprog\Shop\Services\GeoServices\MapboxService;

class DeliveryCalculatorService
{
    protected array   $config;
    protected ?string $selectedService = null;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Принудительно выбрать гео-сервис.
     * Возвращает clone, чтобы не менять глобальное состояние.
     */
    public function via(string $service): static
    {
        $clone = clone $this;
        $clone->selectedService = $service;
        return $clone;
    }

    /**
     * Рассчитать доставку из точки А в точку Б.
     *
     * @param array $from ['lat' => float, 'lng' => float]
     * @param array $to   ['lat' => float, 'lng' => float]
     */
    public function calculate(array $from, array $to): array
    {
        return $this->resolveService()->calculate($from, $to);
    }

    protected function resolveService(): GeoServiceInterface
    {
        $name = $this->selectedService ?? ($this->config['delivery_service'] ?? 'haversine');

        return match ($name) {
            'openroute' => new OpenRouteService($this->config),
            'mapbox'    => new MapboxService($this->config),
            default     => new HaversineService($this->config),
        };
    }
}
