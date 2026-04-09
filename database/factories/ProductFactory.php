<?php

namespace Webprog\Shop\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Webprog\Shop\Models\Product;
use Webprog\Shop\Models\Category;
use Webprog\Shop\Models\Supplier;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);
        return [
            'name'        => ucfirst($name),
            'slug'        => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1, 99999),
            'description' => $this->faker->paragraph(),
            'price'       => $this->faker->randomFloat(2, 1, 10000),
            'stock_qty'   => $this->faker->numberBetween(0, 500),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'supplier_id' => Supplier::inRandomOrder()->first()?->id ?? Supplier::factory(),
            'is_active'   => $this->faker->boolean(90),
        ];
    }
}
