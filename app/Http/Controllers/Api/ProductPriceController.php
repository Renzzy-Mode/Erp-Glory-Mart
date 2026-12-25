<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'customer_type' => ['required', 'in:umum,member,grosir'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'margin_percent' => ['nullable', 'numeric', 'min:0'],
            'valid_from' => ['required', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'is_active' => ['boolean'],
        ]);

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
