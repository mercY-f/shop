<?php

namespace Webprog\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Webprog\Shop\Models\Category;
use Webprog\Shop\Models\Supplier;
use Webprog\Shop\Models\Product;
use Webprog\Shop\Models\Customer;
use Webprog\Shop\Models\Warehouse;
use Webprog\Shop\Models\Order;

class ShopDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Root categories
        Category::factory(5)->create();

        // Sub-categories attached to random parent
        $parentIds = Category::pluck('id');
        Category::factory(10)->create([
            'parent_id' => fn() => $parentIds->random(),
        ]);

        // Suppliers
        Supplier::factory(10)->create();

        // Products (depend on categories & suppliers existing)
        Product::factory(50)->create();

        // Customers
        Customer::factory(20)->create();

        // Warehouses
        Warehouse::factory(5)->create();

        // Orders (depend on customers & warehouses)
        Order::factory(30)->create();
    }
}
