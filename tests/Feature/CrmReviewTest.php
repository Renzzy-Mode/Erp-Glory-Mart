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

class CrmReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_review_tied_to_purchased_item_duplicate_rejected_and_customer_history(): void
    {
        $admin = User::where('email', 'admin@glorymart.test')->first();
        $kasirRole = Role::where('name', 'kasir')->first();
        $location = Location::first();

        $kasir = User::create([
            'name' => 'Kasir CRM',
            'email' => 'kasir.crm@glorymart.test',
            'password' => Hash::make('Password123'),
            'role_id' => $kasirRole->id,
            'location_id' => $location->id,
        ]);

        $cat = Category::create(['name' => 'Snack']);
        $product = Product::create([
            'category_id' => $cat->id,
            'sku' => 'SNK-001',
            'name' => 'Keripik Kentang',
            'unit' => 'pcs',
            'last_purchase_price' => 8000,
        ]);

        ProductPrice::create([
            'product_id' => $product->id,
            'customer_type' => 'umum',
            'selling_price' => 12000,
            'valid_from' => now()->toDateString(),
            'is_active' => true,
            'updated_by' => $admin->id,
            'approved_by' => $admin->id,
        ]);

        $customer = Customer::create([
            'name' => 'Andi Wijaya',
            'customer_type' => 'umum',
            'registered_at' => now()->toDateString(),
        ]);

        Stock::create([
            'location_id' => $location->id,
            'product_id' => $product->id,
            'quantity' => 10,
            'min_stock' => 2,
        ]);

        $so = $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/sales-orders', [
                'customer_id' => $customer->id,
                'location_id' => $location->id,
                'items' => [['product_id' => $product->id, 'qty' => 3]],
            ])
            ->assertCreated()
            ->json('sales_order');

        $soItemId = $so['items'][0]['id'];

        $review = $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/product-reviews', [
                'sales_order_item_id' => $soItemId,
                'rating' => 2,
                'feedback_category' => 'kemasan',
                'review_text' => 'Kemasan sobek, ditindaklanjuti ganti baru.',
            ])
            ->assertCreated()
            ->assertJsonPath('review.product_id', $product->id)
            ->assertJsonPath('review.customer_id', $customer->id)
            ->json('review');

        // Duplicate review rejected
        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/product-reviews', [
                'sales_order_item_id' => $soItemId,
                'rating' => 5,
                'feedback_category' => 'kualitas',
            ])
            ->assertUnprocessable();

        // Toggle visibility
        $this->actingAs($kasir, 'sanctum')
            ->patchJson("/api/product-reviews/{$review['id']}/visibility")
            ->assertOk()
            ->assertJsonPath('review.is_visible', false);

        // Customer history
        $this->actingAs($kasir, 'sanctum')
            ->getJson("/api/customers/{$customer->id}/history")
            ->assertOk()
            ->assertJsonPath('summary.transaction_count', 1)
            ->assertJsonPath('summary.total_spent', '36000.00');
    }
}
