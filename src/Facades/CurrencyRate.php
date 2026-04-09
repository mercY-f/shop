<?php

namespace Webprog\Shop\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static float  get(string $currency)
 * @method static float  convert(float $amount, string $currency)
 * @method static array  getRates()
 * @method static string getBaseCurrency()
 * @method static void   clearCache()
 *
 * @see \Webprog\Shop\Services\CurrencyRateService
 */
class CurrencyRate extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'shop.currency';
    }
}
