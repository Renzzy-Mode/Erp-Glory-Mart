<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use App\Models\Role;
use App\Models\Stock;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_stock_status_min_stock_adjustment_and_negative_guard(): void
    {
        $warehouseRole = Role::where('name', 'petugas_gudang')->first();
        $location = Location::first();

        $warehouse = User::create([
            'name' => 'Gudang',
            'email' => 'gudang.inv@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $warehouseRole->id,
            'location_id' => $location->id,
        ]);

        $cat = Category::create(['name' => 'Sembako']);
        $product = Product::create([
            'category_id' => $cat->id,
            'sku' => 'SMB-100',
            'name' => 'Gula Pasir 1kg',
            'unit' => 'kg',
        ]);

        // Positive adjustment
        $this->actingAs($warehouse, 'sanctum')
            ->postJson('/api/stocks/adjust', [
                'location_id' => $location->id,
                'product_id' => $product->id,
                'type' => 'adjustment',
                'qty_delta' => 10,
                'reference_no' => 'OPNAME-001',
                'notes' => 'Stok awal opname',
            ])
            ->assertOk()
            ->assertJsonPath('stock.quantity', 10);

        $stock = Stock::where('location_id', $location->id)->where('product_id', $product->id)->first();

        // Update min_stock to 12 -> status becomes Perlu Dipesan
        $this->actingAs($warehouse, 'sanctum')
            ->putJson("/api/stocks/{$stock->id}/min-stock", ['min_stock' => 12])
            ->assertOk();

        $this->actingAs($warehouse, 'sanctum')
            ->getJson('/api/stocks?low_stock=1')
            ->assertOk()
            ->assertJsonPath('data.0.availability_status', 'Perlu Dipesan');

        // Negative adjustment exceeding balance -> 422
        $this->actingAs($warehouse, 'sanctum')
            ->postJson('/api/stocks/adjust', [
                'location_id' => $location->id,
                'product_id' => $product->id,
                'type' => 'adjustment',
                'qty_delta' => -20,
                'reference_no' => 'OPNAME-002',
                'notes' => 'Tes stok minus',
            ])
            ->assertUnprocessable();

        // Valid negative return
        $this->actingAs($warehouse, 'sanctum')
            ->postJson('/api/stocks/adjust', [
                'location_id' => $location->id,
                'product_id' => $product->id,
                'type' => 'return',
                'qty_delta' => -2,
                'reference_no' => 'RET-001',
                'notes' => 'Retur barang rusak',
            ])
            ->assertOk()
            ->assertJsonPath('stock.quantity', 8);

        $this->actingAs($warehouse, 'sanctum')
            ->getJson("/api/stock-movements?product_id={$product->id}")
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_adjust_stock_requires_notes_and_valid_type(): void
    {
        $warehouse = User::where('email', 'gudang@glorymart.test')->first();
        $location = Location::first();
        $cat = Category::create(['name' => 'Umum']);
        $product = Product::create(['category_id' => $cat->id, 'sku' => 'UMM-001', 'name' => 'Tisu', 'unit' => 'pack']);

        $this->actingAs($warehouse, 'sanctum')
            ->postJson('/api/stocks/adjust', [
                'location_id' => $location->id,
                'product_id' => $product->id,
                'type' => 'invalid_type',
                'qty_delta' => 5,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'notes']);
    }
}
