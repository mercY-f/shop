<?php

namespace Webprog\Shop\Services\GeoServices;

use Illuminate\Support\Facades\Http;
use Webprog\Shop\Services\GeoServices\Contracts\GeoServiceInterface;

/**
 * Гео-сервис №1: OpenRouteService API
 * Бесплатный ключ: https://openrouteservice.org/dev/#/signup
 */
class OpenRouteService implements GeoServiceInterface
{
    protected string $apiKey;
    protected float  $ratePerKm;

    public function __construct(array $config)
    {
        $this->apiKey    = $config['openroute_api_key'] ?? '';
        $this->ratePerKm = (float) ($config['delivery_rate_per_km'] ?? 0.5);
    }

    public function calculate(array $from, array $to): array
    {
        if (empty($this->apiKey)) {
            return $this->fallback($from, $to, 'openroute (no api key → haversine)');
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders(['Authorization' => $this->apiKey])
                ->post('https://api.openrouteservice.org/v2/directions/driving-car/json', [
                    'coordinates' => [
                        [(float) $from['lng'], (float) $from['lat']],
                        [(float) $to['lng'],   (float) $to['lat']],
                    ],
                ]);

            if ($response->successful()) {
                $distanceM  = $response->json('routes.0.summary.distance', 0);
                $distanceKm = $distanceM / 1000;

                return [
                    'distance_km' => round($distanceKm, 2),
                    'cost'        => round($distanceKm * $this->ratePerKm, 2),
                    'service'     => 'openroute',
                ];
            }
        } catch (\Throwable) {
            // Fallback ниже
        }

        return $this->fallback($from, $to, 'openroute (api error → haversine)');
    }

    protected function fallback(array $from, array $to, string $label): array
    {
        $haversine = new HaversineService(['delivery_rate_per_km' => $this->ratePerKm]);
        $result    = $haversine->calculate($from, $to);
        $result['service'] = $label;
        return $result;
    }
}
