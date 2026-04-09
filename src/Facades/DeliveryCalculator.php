<?php

namespace Webprog\Shop\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array  calculate(array $from, array $to)
 * @method static static via(string $service)
 *
 * @see \Webprog\Shop\Services\DeliveryCalculatorService
 */
class DeliveryCalculator extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'shop.delivery';
    }
}
