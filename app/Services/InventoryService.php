<?php

namespace App\Services;

use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function adjustStock(
        int $locationId,
        int $productId,
        int $qtyDelta,
        string $type,
        string $referenceNo,
        ?string $notes = null,
    ): Stock {
        return DB::transaction(function () use ($locationId, $productId, $qtyDelta, $type, $referenceNo, $notes) {
            $stock = Stock::where('location_id', $locationId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                $stock = Stock::create([
                    'location_id' => $locationId,
                    'product_id' => $productId,
                    'quantity' => 0,
                    'min_stock' => 0,
                ]);
                $stock = Stock::whereKey($stock->id)->lockForUpdate()->first();
            }

            $newQty = $stock->quantity + $qtyDelta;

            if ($newQty < 0) {
                throw ValidationException::withMessages([
                    'quantity' => ['Stok tidak mencukupi.'],
                ]);
            }

            $stock->update(['quantity' => $newQty]);

            StockMovement::create([
                'product_id' => $productId,
                'location_id' => $locationId,
                'reference_no' => $referenceNo,
                'type' => $type,
                'qty' => $qtyDelta,
                'balance_after' => $newQty,
                'notes' => $notes,
                'created_at' => now(),
            ]);

            return $stock->fresh();
        });
    }
}
