<?php

namespace Database\Seeders;

use App\Models\{User, Product, Warehouse, Stock};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('Welcome@123')
        ]);

        $products = Product::factory(5)->create();
        $warehouses = Warehouse::factory(3)->create();
        foreach ($products as $product) {
            foreach ($warehouses as $warehouse) {
                Stock::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'quantity' => rand(5, 100),
                    'expires_at' => now()->addDays(rand(1, 15))
                ]);
            }
        }
    }
}