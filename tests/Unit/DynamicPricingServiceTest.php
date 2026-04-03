<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\DynamicPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DynamicPricingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dynamic_pricing()
    {
        $service = new DynamicPricingService();

        $product = Product::factory()->create([
            'base_price' => 100
        ]);

        // ✅ Create warehouse
        $warehouse = Warehouse::factory()->create();

        // ✅ Add stock WITH warehouse_id
        $product->stocks()->create([
            'quantity' => 5,
            'warehouse_id' => $warehouse->id
        ]);

        $product->load('stocks');

        $price = $service->calculate($product);

        $this->assertEquals(130, $price);
    }
}