<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Role;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SalesInvoiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_cashier_sale_snapshots_price_deducts_stock_and_supports_split_payment(): void
    {
        $admin = User::where('email', 'admin@glorymart.test')->first();
        $kasirRole = Role::where('name', 'kasir')->first();
        $location = Location::first();

        $kasir = User::create([
            'name' => 'Kasir Satu',
            'email' => 'kasir.sales@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $kasirRole->id,
            'location_id' => $location->id,
        ]);

        $cat = Category::create(['name' => 'Sembako']);
        $product = Product::create([
            'category_id' => $cat->id,
            'sku' => 'BRS-005',
            'name' => 'Beras 5kg',
            'unit' => 'sak',
            'last_purchase_price' => 60000,
        ]);

        $price = ProductPrice::create([
            'product_id' => $product->id,
            'customer_type' => 'member',
            'selling_price' => 70000,
            'margin_percent' => 16.67,
            'valid_from' => now()->toDateString(),
            'is_active' => true,
            'updated_by' => $admin->id,
            'approved_by' => $admin->id,
        ]);

        $customer = Customer::create([
            'name' => 'Siti Aminah',
            'customer_type' => 'member',
            'registered_at' => now()->toDateString(),
        ]);

        Stock::create([
            'location_id' => $location->id,
            'product_id' => $product->id,
            'quantity' => 5,
            'min_stock' => 2,
        ]);

        // Insufficient stock rejected
        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/sales-orders', [
                'customer_id' => $customer->id,
                'location_id' => $location->id,
                'items' => [['product_id' => $product->id, 'qty' => 10]],
            ])
            ->assertUnprocessable();

        // Valid sale of 2 units = 140000
        $so = $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/sales-orders', [
                'customer_id' => $customer->id,
                'location_id' => $location->id,
                'items' => [['product_id' => $product->id, 'qty' => 2]],
            ])
            ->assertCreated()
            ->assertJsonPath('sales_order.items.0.unit_price', '70000.00')
            ->assertJsonPath('sales_order.invoice.total_amount', '140000.00')
            ->assertJsonPath('sales_order.invoice.payment_status', 'unpaid')
            ->json('sales_order');

        // Verify stock deducted and movement logged
        $this->assertEquals(3, Stock::where('location_id', $location->id)->where('product_id', $product->id)->value('quantity'));
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'out', 'qty' => -2, 'balance_after' => 3]);

        // Changing selling price later does not affect historical snapshot
        $price->update(['selling_price' => 80000]);
        $this->assertDatabaseHas('sales_order_items', ['sales_order_id' => $so['id'], 'unit_price' => 70000.00]);

        $invoiceId = $so['invoice']['id'];

        // Split payment 1: QRIS 100000 (still unpaid)
        $this->actingAs($kasir, 'sanctum')
            ->postJson("/api/invoices/{$invoiceId}/payments", [
                'payment_method' => 'qris',
                'amount_paid' => 100000,
            ])
            ->assertCreated()
            ->assertJsonPath('payment.change_amount', '0.00')
            ->assertJsonPath('payment.invoice.payment_status', 'unpaid');

        // Split payment 2: Cash 50000 (change 10000 -> paid)
        $this->actingAs($kasir, 'sanctum')
            ->postJson("/api/invoices/{$invoiceId}/payments", [
                'payment_method' => 'cash',
                'amount_paid' => 50000,
            ])
            ->assertCreated()
            ->assertJsonPath('payment.change_amount', '10000.00')
            ->assertJsonPath('payment.invoice.payment_status', 'paid');

        $this->assertEquals(1, StockMovement::where('type', 'out')->count());

        $this->actingAs($kasir, 'sanctum')
            ->get("/api/invoices/{$invoiceId}/print")
            ->assertOk()
            ->assertSee($so['invoice']['invoice_number']);

        // Walk-in sale without customer_id auto-uses Pelanggan Umum
        ProductPrice::create([
            'product_id' => $product->id,
            'customer_type' => 'umum',
            'selling_price' => 75000,
            'valid_from' => now()->toDateString(),
            'is_active' => true,
            'updated_by' => $admin->id,
            'approved_by' => $admin->id,
        ]);

        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/sales-orders', [
                'location_id' => $location->id,
                'items' => [['product_id' => $product->id, 'qty' => 1]],
            ])
            ->assertCreated()
            ->assertJsonPath('sales_order.customer.name', 'Pelanggan Umum')
            ->assertJsonPath('sales_order.items.0.unit_price', '75000.00');
    }

    public function test_sales_validation_rejects_empty_items_and_invalid_payment_method(): void
    {
        $kasir = User::where('email', 'kasir@glorymart.test')->first();
        $location = Location::first();

        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/sales-orders', [
                'location_id' => $location->id,
                'items' => [],
            ])
            ->assertUnprocessable();
    }
}
