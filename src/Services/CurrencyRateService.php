<?php

namespace Webprog\Shop\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CurrencyRateService
{
    protected string $baseCurrency;

    public function __construct(array $config)
    {
        $this->baseCurrency = strtoupper($config['currency_base'] ?? 'USD');
    }

    /** Получить курс одной валюты относительно базовой. */
    public function get(string $currency): float
    {
        $rates = $this->getRates();
        return (float) ($rates[strtoupper($currency)] ?? 1.0);
    }

    /** Конвертировать сумму из базовой валюты. */
    public function convert(float $amount, string $currency): float
    {
        return round($amount * $this->get($currency), 2);
    }

    /** Получить все курсы (с кешем на 1 час). */
    public function getRates(): array
    {
        $cacheKey = "shop_currency_{$this->baseCurrency}_rates";

        return Cache::remember($cacheKey, 3600, function () {
            try {
                $url      = "https://open.er-api.com/v6/latest/{$this->baseCurrency}";
                $response = Http::timeout(10)->get($url);

                if ($response->successful() && $response->json('result') === 'success') {
                    return $response->json('rates');
                }
            } catch (\Throwable) {
                // Используем запасные курсы
            }

            return $this->getFallbackRates();
        });
    }

    /** Базовая валюта. */
    public function getBaseCurrency(): string
    {
        return $this->baseCurrency;
    }

    /** Сбросить кеш курсов. */
    public function clearCache(): void
    {
        Cache::forget("shop_currency_{$this->baseCurrency}_rates");
    }

    /** Запасные курсы (используются если API недоступен). */
    protected function getFallbackRates(): array
    {
        return [
            'USD' => 1.0,
            'EUR' => 0.92,
            'GBP' => 0.79,
            'UAH' => 41.5,
            'PLN' => 3.95,
            'JPY' => 149.5,
            'CNY' => 7.24,
            'RUB' => 92.0,
        ];
    }
}
