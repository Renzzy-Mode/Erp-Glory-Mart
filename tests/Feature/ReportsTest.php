<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Role;
use App\Models\Stock;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_manager_can_access_all_reports_with_accurate_margin_while_kasir_is_forbidden(): void
    {
        $admin = User::where('email', 'admin@glorymart.test')->first();
        $managerRole = Role::where('name', 'pemilik_manajer')->first();
        $kasirRole = Role::where('name', 'kasir')->first();
        $location = Location::first();

        $manager = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $managerRole->id,
            'location_id' => $location->id,
        ]);

        $kasir = User::create([
            'name' => 'Kasir Report',
            'email' => 'kasir.report@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $kasirRole->id,
            'location_id' => $location->id,
        ]);

        $cat = Category::create(['name' => 'Minuman']);
        $product = Product::create([
            'category_id' => $cat->id,
            'sku' => 'TEA-001',
            'name' => 'Teh Botol',
            'unit' => 'pcs',
            'last_purchase_price' => 3000,
        ]);

        ProductPrice::create([
            'product_id' => $product->id,
            'customer_type' => 'umum',
            'selling_price' => 5000,
            'valid_from' => now()->toDateString(),
            'is_active' => true,
            'updated_by' => $admin->id,
            'approved_by' => $admin->id,
        ]);

        $customer = Customer::create([
            'name' => 'Pelanggan Umum',
            'customer_type' => 'umum',
            'registered_at' => now()->toDateString(),
        ]);

        Stock::create([
            'location_id' => $location->id,
            'product_id' => $product->id,
            'quantity' => 10,
            'min_stock' => 5,
        ]);

        // 4 * 5000 = 20000 revenue, 4 * 3000 = 12000 COGS, 8000 gross margin
        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/sales-orders', [
                'customer_id' => $customer->id,
                'location_id' => $location->id,
                'items' => [['product_id' => $product->id, 'qty' => 4]],
            ])
            ->assertCreated();

        // Kasir forbidden from reports
        $this->actingAs($kasir, 'sanctum')->getJson('/api/dashboard')->assertForbidden();
        $this->actingAs($kasir, 'sanctum')->getJson('/api/reports/sales-margin')->assertForbidden();

        // Manager can access all 6 endpoints
        $this->actingAs($manager, 'sanctum')
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('kpis.total_sales', '20000.00');

        $this->actingAs($manager, 'sanctum')->getJson('/api/reports/stocks')->assertOk();
        $this->actingAs($manager, 'sanctum')->getJson('/api/reports/purchasing')->assertOk();
        $this->actingAs($manager, 'sanctum')->getJson('/api/reports/customers-prices')->assertOk();
        $this->actingAs($manager, 'sanctum')->getJson('/api/reports/reviews')->assertOk();

        $this->actingAs($manager, 'sanctum')
            ->getJson('/api/reports/sales-margin')
            ->assertOk()
            ->assertJsonPath('summary.total_revenue', '20000.00')
            ->assertJsonPath('summary.estimated_cogs', '12000.00')
            ->assertJsonPath('summary.estimated_gross_margin', '8000.00');

        $this->actingAs($manager, 'sanctum')
            ->get('/api/reports/stocks/export')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($manager, 'sanctum')
            ->get('/api/reports/unknown/export')
            ->assertNotFound();
    }
}
