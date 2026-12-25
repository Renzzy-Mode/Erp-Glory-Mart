<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_can_crud_master_data_and_approve_price(): void
    {
        $admin = User::where('email', 'admin@glorymart.test')->first();

        $cat = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/categories', ['name' => 'Sembako', 'description' => 'Bahan pokok'])
            ->assertCreated()
            ->json('category');

        $product = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/products', [
                'category_id' => $cat['id'],
                'sku' => 'SKU-001',
                'barcode' => '8991234567890',
                'name' => 'Beras Premium 5kg',
                'unit' => 'sak',
                'last_purchase_price' => 65000,
            ])
            ->assertCreated()
            ->json('product');

        $supplier = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/suppliers', [
                'name' => 'PT Sumber Pangan',
                'address' => 'Bekasi',
                'phone' => '08123456789',
            ])
            ->assertCreated()
            ->json('supplier');

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/suppliers/{$supplier['id']}/prices", [
                'product_id' => $product['id'],
                'purchase_price' => 65000,
                'lead_time_days' => 2,
                'effective_from' => '2026-12-25',
            ])
            ->assertCreated();

        $customer = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/customers', [
                'name' => 'Budi Santoso',
                'customer_type' => 'member',
                'registered_at' => '2026-12-25',
            ])
            ->assertCreated()
            ->json('customer');

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/customers/{$customer['id']}/branches", [
                'address' => 'Jl. Merdeka No. 1',
                'phone_wa' => '081298765432',
            ])
            ->assertCreated();

        $price = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/product-prices', [
                'product_id' => $product['id'],
                'customer_type' => 'member',
                'selling_price' => 72000,
                'margin_percent' => 10.77,
                'valid_from' => '2026-12-25',
            ])
            ->assertCreated()
            ->json('product_price');

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/product-prices/{$price['id']}/approve")
            ->assertOk()
            ->assertJsonPath('product_price.approved_by', $admin->id);
    }

    public function test_kasir_can_view_products_but_cannot_create_products(): void
    {
        $kasirRole = Role::where('name', 'kasir')->first();
        $kasir = User::create([
            'name' => 'Kasir Master',
            'email' => 'kasir.master@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $kasirRole->id,
        ]);

        $this->actingAs($kasir, 'sanctum')->getJson('/api/products')->assertOk();
        $this->actingAs($kasir, 'sanctum')->postJson('/api/products', [])->assertForbidden();
    }
}
