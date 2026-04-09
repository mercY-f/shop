<?php

namespace Webprog\Shop\Services\GeoServices\Contracts;

interface GeoServiceInterface
{
    /**
     * Рассчитать расстояние и стоимость доставки.
     *
     * @param array $from ['lat' => float, 'lng' => float]
     * @param array $to   ['lat' => float, 'lng' => float]
     * @return array ['distance_km' => float, 'cost' => float, 'service' => string]
     */
    public function calculate(array $from, array $to): array;
}
