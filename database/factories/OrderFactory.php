<?php

namespace Webprog\Shop\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webprog\Shop\Models\Order;
use Webprog\Shop\Models\Customer;
use Webprog\Shop\Models\Warehouse;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'customer_id'  => Customer::inRandomOrder()->first()?->id ?? Customer::factory(),
            'warehouse_id' => Warehouse::inRandomOrder()->first()?->id ?? Warehouse::factory(),
            'status'       => $this->faker->randomElement(['pending', 'processing', 'shipped', 'delivered', 'cancelled']),
            'total_amount' => $this->faker->randomFloat(2, 10, 50000),
            'delivery_cost'=> $this->faker->randomFloat(2, 0, 500),
            'currency'     => $this->faker->randomElement(['USD', 'EUR', 'GBP', 'UAH']),
            'from_lat'     => $this->faker->latitude(),
            'from_lng'     => $this->faker->longitude(),
            'to_lat'       => $this->faker->latitude(),
            'to_lng'       => $this->faker->longitude(),
            'notes'        => $this->faker->optional()->sentence(),
        ];
    }
}
