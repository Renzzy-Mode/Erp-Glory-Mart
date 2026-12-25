<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductPriceRequest;
use App\Models\ActivityLog;
use App\Models\ProductPrice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductPriceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $prices = ProductPrice::with(['product', 'updater:id,name', 'approver:id,name'])
            ->when($request->query('product_id'), fn ($q, $pid) => $q->where('product_id', $pid))
            ->paginate(20);

        return response()->json($prices);
    }

    public function store(StoreProductPriceRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $price = ProductPrice::create([
            ...$validated,
            'is_active' => $validated['is_active'] ?? true,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json(['product_price' => $price], 201);
    }

    public function approve(Request $request, ProductPrice $productPrice): JsonResponse
    {
        if ($productPrice->updated_by === $request->user()->id && ! $request->user()->hasRole('admin_sistem')) {
            return response()->json([
                'message' => 'Segregation of Duties: pembuat harga tidak dapat menyetujui pengajuannya sendiri.',
            ], 422);
        }

        $productPrice->update(['approved_by' => $request->user()->id]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'approve_price',
            'module' => 'master',
            'description' => "Menyetujui harga jual produk #{$productPrice->product_id} ({$productPrice->customer_type}).",
        ]);

        return response()->json([
            'message' => 'Harga jual berhasil disetujui.',
            'product_price' => $productPrice->load(['product', 'approver:id,name']),
        ]);
    }
}
