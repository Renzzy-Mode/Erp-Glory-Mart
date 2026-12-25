<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use App\Models\Role;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PurchasingScmTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_po_approval_segregation_of_duties_and_partial_to_completed_grn(): void
    {
        $purchasingRole = Role::where('name', 'petugas_pembelian')->first();
        $managerRole = Role::where('name', 'pemilik_manajer')->first();
        $warehouseRole = Role::where('name', 'petugas_gudang')->first();
        $location = Location::first();

        $purchasingUser = User::create([
            'name' => 'Staff Pembelian',
            'email' => 'purchasing@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $purchasingRole->id,
            'location_id' => $location->id,
        ]);

        $managerUser = User::create([
            'name' => 'Manajer',
            'email' => 'manager@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $managerRole->id,
            'location_id' => $location->id,
        ]);

        $warehouseUser = User::create([
            'name' => 'Staff Gudang',
            'email' => 'warehouse@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $warehouseRole->id,
            'location_id' => $location->id,
        ]);

        $category = Category::create(['name' => 'Minuman']);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'MIN-001',
            'name' => 'Air Mineral 600ml',
            'unit' => 'dus',
            'last_purchase_price' => 30000,
        ]);
        $supplier = Supplier::create([
            'name' => 'PT Tirta Jaya',
            'address' => 'Bekasi',
            'phone' => '081234567890',
        ]);

        $po = $this->actingAs($purchasingUser, 'sanctum')
            ->postJson('/api/purchase-orders', [
                'supplier_id' => $supplier->id,
                'location_id' => $location->id,
                'order_date' => '2026-12-25',
                'items' => [
                    ['product_id' => $product->id, 'qty_ordered' => 10, 'unit_cost' => 35000],
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('purchase_order.status', 'pending_approval')
            ->assertJsonPath('purchase_order.total_amount', '350000.00')
            ->json('purchase_order');

        $poItemId = $po['items'][0]['id'];

        // Purchasing user cannot approve own PO (missing purchasing.approve permission)
        $this->actingAs($purchasingUser, 'sanctum')
            ->postJson("/api/purchase-orders/{$po['id']}/approve")
            ->assertForbidden();

        // Manager approves PO
        $this->actingAs($managerUser, 'sanctum')
            ->postJson("/api/purchase-orders/{$po['id']}/approve")
            ->assertOk()
            ->assertJsonPath('purchase_order.status', 'ordered')
            ->assertJsonPath('purchase_order.approved_by', $managerUser->id);

        // Partial GRN: 4 of 10
        $this->actingAs($warehouseUser, 'sanctum')
            ->postJson('/api/goods-receipts', [
                'purchase_order_item_id' => $poItemId,
                'qty_received' => 4,
                'delivery_date' => '2026-12-25',
                'notes' => 'Pengiriman tahap 1',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('purchase_orders', ['id' => $po['id'], 'status' => 'partial']);
        $this->assertDatabaseHas('stocks', ['location_id' => $location->id, 'product_id' => $product->id, 'quantity' => 4]);

        // Over-receive rejected
        $this->actingAs($warehouseUser, 'sanctum')
            ->postJson('/api/goods-receipts', [
                'purchase_order_item_id' => $poItemId,
                'qty_received' => 7,
                'delivery_date' => '2026-12-25',
            ])
            ->assertUnprocessable();

        // Remaining GRN: 6 of 10 -> completed
        $this->actingAs($warehouseUser, 'sanctum')
            ->postJson('/api/goods-receipts', [
                'purchase_order_item_id' => $poItemId,
                'qty_received' => 6,
                'delivery_date' => '2026-12-25',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('purchase_orders', ['id' => $po['id'], 'status' => 'completed']);
        $this->assertEquals(10, Stock::where('location_id', $location->id)->where('product_id', $product->id)->value('quantity'));
        $this->assertEquals('35000.00', $product->fresh()->last_purchase_price);
        $this->assertEquals(2, StockMovement::where('product_id', $product->id)->where('type', 'in')->count());
    }

    public function test_cannot_double_approve_po_or_receive_unapproved_po(): void
    {
        $purchasing = User::where('email', 'pembelian@glorymart.test')->first();
        $manager = User::where('email', 'manajer@glorymart.test')->first();
        $warehouse = User::where('email', 'gudang@glorymart.test')->first();
        $location = Location::first();

        $cat = Category::create(['name' => 'Snack']);
        $product = Product::create(['category_id' => $cat->id, 'sku' => 'SNK-001', 'name' => 'Keripik', 'unit' => 'pcs']);
        $supplier = Supplier::create(['name' => 'PT Snack', 'address' => 'Jakarta', 'phone' => '08111']);

        $po = $this->actingAs($purchasing, 'sanctum')
            ->postJson('/api/purchase-orders', [
                'supplier_id' => $supplier->id,
                'location_id' => $location->id,
                'order_date' => '2026-12-25',
                'items' => [['product_id' => $product->id, 'qty_ordered' => 5, 'unit_cost' => 10000]],
            ])
            ->assertCreated()
            ->json('purchase_order');

        $this->actingAs($warehouse, 'sanctum')
            ->postJson('/api/goods-receipts', [
                'purchase_order_item_id' => $po['items'][0]['id'],
                'qty_received' => 1,
                'delivery_date' => '2026-12-25',
            ])
            ->assertUnprocessable();

        $this->actingAs($manager, 'sanctum')
            ->postJson("/api/purchase-orders/{$po['id']}/approve")
            ->assertOk();

        $this->actingAs($manager, 'sanctum')
            ->postJson("/api/purchase-orders/{$po['id']}/approve")
            ->assertUnprocessable();
    }
}
