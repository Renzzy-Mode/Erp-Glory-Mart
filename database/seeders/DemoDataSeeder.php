<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Stock;
use App\Models\Supplier;
use App\Models\SupplierPrice;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $location = Location::where('code', 'LOC-001')->first();
        $purchasing = User::where('email', 'pembelian@glorymart.test')->first();
        $manager = User::where('email', 'manajer@glorymart.test')->first();

        if (! $location || ! $purchasing || ! $manager) {
            return;
        }

        $sembako = Category::firstOrCreate(['name' => 'Sembako'], ['description' => 'Bahan pangan pokok']);
        $minuman = Category::firstOrCreate(['name' => 'Minuman'], ['description' => 'Air mineral & minuman kemasan']);
        $rumah = Category::firstOrCreate(['name' => 'Kebutuhan Rumah'], ['description' => 'Sabun, deterjen, dan tisu']);

        $products = [
            ['cat' => $sembako->id, 'sku' => 'SMB-001', 'barcode' => '8990001000011', 'name' => 'Beras Premium 5kg', 'unit' => 'sak', 'cost' => 62000, 'sell' => 72000, 'qty' => 40, 'min' => 10],
            ['cat' => $sembako->id, 'sku' => 'SMB-002', 'barcode' => '8990001000028', 'name' => 'Minyak Goreng 2L', 'unit' => 'pouch', 'cost' => 31000, 'sell' => 36500, 'qty' => 50, 'min' => 12],
            ['cat' => $minuman->id, 'sku' => 'MIN-001', 'barcode' => '8990002000018', 'name' => 'Air Mineral 600ml (Dus)', 'unit' => 'dus', 'cost' => 34000, 'sell' => 42000, 'qty' => 30, 'min' => 8],
            ['cat' => $rumah->id, 'sku' => 'RMH-001', 'barcode' => '8990003000015', 'name' => 'Deterjen Bubuk 800g', 'unit' => 'pack', 'cost' => 18500, 'sell' => 23000, 'qty' => 25, 'min' => 10],
        ];

        $supplier = Supplier::firstOrCreate(
            ['name' => 'PT Sumber Pangan Nusantara'],
            ['address' => 'Kawasan Industri Jababeka, Bekasi', 'phone' => '021-89001122', 'email' => 'order@sumberpangan.test']
        );

        foreach ($products as $item) {
            $product = Product::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $item['cat'],
                    'barcode' => $item['barcode'],
                    'name' => $item['name'],
                    'unit' => $item['unit'],
                    'last_purchase_price' => $item['cost'],
                    'is_active' => true,
                ]
            );

            Stock::firstOrCreate(
                ['location_id' => $location->id, 'product_id' => $product->id],
                ['quantity' => $item['qty'], 'min_stock' => $item['min']]
            );

            SupplierPrice::firstOrCreate(
                ['supplier_id' => $supplier->id, 'product_id' => $product->id, 'effective_from' => '2026-12-01'],
                ['purchase_price' => $item['cost'], 'lead_time_days' => 2]
            );

            foreach (['umum' => 1.0, 'member' => 0.95, 'grosir' => 0.90] as $type => $factor) {
                $sell = round($item['sell'] * $factor, -2);
                ProductPrice::firstOrCreate(
                    ['product_id' => $product->id, 'customer_type' => $type, 'valid_from' => '2026-12-01'],
                    [
                        'selling_price' => $sell,
                        'margin_percent' => round((($sell - $item['cost']) / $item['cost']) * 100, 2),
                        'is_active' => true,
                        'updated_by' => $purchasing->id,
                        'approved_by' => $manager->id,
                    ]
                );
            }
        }

        Customer::firstOrCreate(
            ['name' => 'Siti Aminah', 'customer_type' => 'member'],
            ['registered_at' => '2026-12-01']
        );
        Customer::firstOrCreate(
            ['name' => 'Toko Berkah Jaya', 'customer_type' => 'grosir'],
            ['registered_at' => '2026-12-01']
        );
    }
}
