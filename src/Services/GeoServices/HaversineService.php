<?php

namespace Webprog\Shop\Services\GeoServices;

use Webprog\Shop\Services\GeoServices\Contracts\GeoServiceInterface;

/**
 * Математический метод расчёта расстояния — формула Гаверсинуса.
 * Не требует внешних API.
 */
class HaversineService implements GeoServiceInterface
{
    protected float $ratePerKm;

    public function __construct(array $config)
    {
        $this->ratePerKm = (float) ($config['delivery_rate_per_km'] ?? 0.5);
    }

    public function calculate(array $from, array $to): array
    {
        $distanceKm = $this->haversineDistance(
            (float) $from['lat'],
            (float) $from['lng'],
            (float) $to['lat'],
            (float) $to['lng']
        );

        return [
            'distance_km' => round($distanceKm, 2),
            'cost'        => round($distanceKm * $this->ratePerKm, 2),
            'service'     => 'haversine',
        ];
    }

    /**
     * Формула Гаверсинуса для расчёта расстояния между двумя точками
     * на поверхности сферы (Земля R=6371 км).
     */
    protected function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R = 6371.0; // Радиус Земли в км

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $R * $c;
    }
}
