<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdjustStockRequest;
use App\Models\ActivityLog;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function stocks(Request $request): JsonResponse
    {
        $stocks = Stock::with(['product.category', 'location'])
            ->when($request->query('location_id'), fn ($q, $lid) => $q->where('location_id', $lid))
            ->when($request->query('product_id'), fn ($q, $pid) => $q->where('product_id', $pid))
            ->when($request->boolean('low_stock'), fn ($q) => $q->whereColumn('quantity', '<=', 'min_stock'))
            ->paginate(20);

        $stocks->getCollection()->transform(function (Stock $stock) {
            $stock->setAttribute(
                'availability_status',
                $stock->quantity <= $stock->min_stock ? 'Perlu Dipesan' : 'Aman'
            );

            return $stock;
        });

        return response()->json($stocks);
    }

    public function updateMinStock(Request $request, Stock $stock): JsonResponse
    {
        $validated = $request->validate([
            'min_stock' => ['required', 'integer', 'min:0'],
        ]);

        $stock->update($validated);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'update_min_stock',
            'module' => 'inventory',
            'description' => "Mengubah min_stock produk #{$stock->product_id} lokasi #{$stock->location_id} menjadi {$stock->min_stock}.",
        ]);

        return response()->json(['stock' => $stock->fresh(['product', 'location'])]);
    }

    public function movements(Request $request): JsonResponse
    {
        $movements = StockMovement::with(['product', 'location'])
            ->when($request->query('product_id'), fn ($q, $pid) => $q->where('product_id', $pid))
            ->when($request->query('location_id'), fn ($q, $lid) => $q->where('location_id', $lid))
            ->when($request->query('type'), fn ($q, $t) => $q->where('type', $t))
            ->when($request->query('from'), fn ($q, $f) => $q->whereDate('created_at', '>=', $f))
            ->when($request->query('to'), fn ($q, $t) => $q->whereDate('created_at', '<=', $t))
            ->latest('created_at')
            ->latest('id')
            ->paginate(20);

        return response()->json($movements);
    }

    public function adjust(AdjustStockRequest $request, InventoryService $inventoryService): JsonResponse
    {
        $validated = $request->validated();

        $stock = $inventoryService->adjustStock(
            $validated['location_id'],
            $validated['product_id'],
            $validated['qty_delta'],
            $validated['type'],
            $validated['reference_no'],
            $validated['notes'],
        );

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => $validated['type'],
            'module' => 'inventory',
            'description' => "Penyesuaian stok ({$validated['type']}) produk #{$validated['product_id']} sebanyak {$validated['qty_delta']} ({$validated['reference_no']}).",
        ]);

        return response()->json([
            'message' => 'Stok berhasil disesuaikan.',
            'stock' => $stock->load(['product', 'location']),
        ]);
    }
}
