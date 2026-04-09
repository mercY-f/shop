<?php

namespace Webprog\Shop\Services\GeoServices;

use Illuminate\Support\Facades\Http;
use Webprog\Shop\Services\GeoServices\Contracts\GeoServiceInterface;

/**
 * Гео-сервис №2: Mapbox Directions API
 * Бесплатный ключ: https://account.mapbox.com/
 */
class MapboxService implements GeoServiceInterface
{
    protected string $apiKey;
    protected float  $ratePerKm;

    public function __construct(array $config)
    {
        $this->apiKey    = $config['mapbox_api_key'] ?? '';
        $this->ratePerKm = (float) ($config['delivery_rate_per_km'] ?? 0.5);
    }

    public function calculate(array $from, array $to): array
    {
        if (empty($this->apiKey)) {
            return $this->fallback($from, $to, 'mapbox (no api key → haversine)');
        }

        try {
            $coords = sprintf(
                '%s,%s;%s,%s',
                (float) $from['lng'], (float) $from['lat'],
                (float) $to['lng'],   (float) $to['lat']
            );

            $response = Http::timeout(10)
                ->get("https://api.mapbox.com/directions/v5/mapbox/driving/{$coords}", [
                    'access_token' => $this->apiKey,
                    'geometries'   => 'geojson',
                    'overview'     => 'false',
                ]);

            if ($response->successful()) {
                $distanceM  = $response->json('routes.0.distance', 0);
                $distanceKm = $distanceM / 1000;

                return [
                    'distance_km' => round($distanceKm, 2),
                    'cost'        => round($distanceKm * $this->ratePerKm, 2),
                    'service'     => 'mapbox',
                ];
            }
        } catch (\Throwable) {
            // Fallback ниже
        }

        return $this->fallback($from, $to, 'mapbox (api error → haversine)');
    }

    protected function fallback(array $from, array $to, string $label): array
    {
        $haversine = new HaversineService(['delivery_rate_per_km' => $this->ratePerKm]);
        $result    = $haversine->calculate($from, $to);
        $result['service'] = $label;
        return $result;
    }
}
