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

    public function test_manager_and_purchasing_can_crud_master_data_and_approve_price(): void
    {
        $manager = User::where('email', 'manajer@glorymart.test')->first();
        $purchasing = User::where('email', 'pembelian@glorymart.test')->first();
        $admin = User::where('email', 'admin@glorymart.test')->first();

        // System admin cannot manage business master data or approve prices
        $this->actingAs($admin, 'sanctum')->getJson('/api/products')->assertForbidden();
        $this->actingAs($admin, 'sanctum')->postJson('/api/categories', ['name' => 'Test'])->assertForbidden();

        $cat = $this->actingAs($manager, 'sanctum')
            ->postJson('/api/categories', ['name' => 'Sembako', 'description' => 'Bahan pokok'])
            ->assertCreated()
            ->json('category');

        $product = $this->actingAs($manager, 'sanctum')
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

        $supplier = $this->actingAs($purchasing, 'sanctum')
            ->postJson('/api/suppliers', [
                'name' => 'PT Sumber Pangan',
                'address' => 'Bekasi',
                'phone' => '08123456789',
            ])
            ->assertCreated()
            ->json('supplier');

        $this->actingAs($purchasing, 'sanctum')
            ->postJson("/api/suppliers/{$supplier['id']}/prices", [
                'product_id' => $product['id'],
                'purchase_price' => 65000,
                'lead_time_days' => 2,
                'effective_from' => '2026-12-25',
            ])
            ->assertCreated();

        $kasir = User::where('email', 'kasir@glorymart.test')->first();
        $customer = $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/customers', [
                'name' => 'Budi Santoso',
                'customer_type' => 'member',
                'registered_at' => '2026-12-25',
            ])
            ->assertCreated()
            ->json('customer');

        $this->actingAs($kasir, 'sanctum')
            ->postJson("/api/customers/{$customer['id']}/branches", [
                'address' => 'Jl. Merdeka No. 1',
                'phone_wa' => '081298765432',
            ])
            ->assertCreated();

        $price = $this->actingAs($purchasing, 'sanctum')
            ->postJson('/api/product-prices', [
                'product_id' => $product['id'],
                'customer_type' => 'member',
                'selling_price' => 72000,
                'margin_percent' => 10.77,
                'valid_from' => '2026-12-25',
            ])
            ->assertCreated()
            ->json('product_price');

        $this->actingAs($manager, 'sanctum')
            ->postJson("/api/product-prices/{$price['id']}/approve")
            ->assertOk()
            ->assertJsonPath('product_price.approved_by', $manager->id);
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

    public function test_duplicate_sku_and_barcode_are_rejected(): void
    {
        $manager = User::where('email', 'manajer@glorymart.test')->first();
        $cat = $this->actingAs($manager, 'sanctum')
            ->postJson('/api/categories', ['name' => 'Minuman'])
            ->assertCreated()
            ->json('category');

        $payload = [
            'category_id' => $cat['id'],
            'sku' => 'DUP-001',
            'barcode' => '8990000000001',
            'name' => 'Kopi Kaleng',
            'unit' => 'kaleng',
        ];

        $this->actingAs($manager, 'sanctum')->postJson('/api/products', $payload)->assertCreated();
        $this->actingAs($manager, 'sanctum')
            ->postJson('/api/products', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sku', 'barcode']);
    }
}
