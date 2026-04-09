<?php

namespace Webprog\Shop\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webprog\Shop\Models\Customer;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'name'    => $this->faker->name(),
            'email'   => $this->faker->unique()->safeEmail(),
            'phone'   => $this->faker->phoneNumber(),
            'address' => $this->faker->streetAddress(),
            'city'    => $this->faker->city(),
            'country' => $this->faker->country(),
        ];
    }
}
