<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ProductReview;
use App\Models\SalesOrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $reviews = ProductReview::with(['product', 'customer', 'salesOrderItem.salesOrder'])
            ->when($request->query('product_id'), fn ($q, $pid) => $q->where('product_id', $pid))
            ->when($request->query('feedback_category'), fn ($q, $c) => $q->where('feedback_category', $c))
            ->when($request->query('rating'), fn ($q, $r) => $q->where('rating', $r))
            ->latest('reviewed_at')
            ->paginate(20);

        return response()->json($reviews);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sales_order_item_id' => ['required', 'integer', 'exists:sales_order_items,id', 'unique:product_reviews,sales_order_item_id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback_category' => ['required', 'in:kualitas,harga,kemasan,pelayanan'],
            'review_text' => ['nullable', 'string'],
        ]);

        $item = SalesOrderItem::with('salesOrder')->findOrFail($validated['sales_order_item_id']);

        $review = ProductReview::create([
            'sales_order_item_id' => $item->id,
            'product_id' => $item->product_id,
            'customer_id' => $item->salesOrder->customer_id,
            'rating' => $validated['rating'],
            'feedback_category' => $validated['feedback_category'],
            'review_text' => $validated['review_text'] ?? null,
            'is_visible' => true,
            'reviewed_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'create',
            'module' => 'crm_reviews',
            'description' => "Mencatat ulasan produk #{$item->product_id} (rating {$review->rating}/5, kategori {$review->feedback_category}).",
        ]);

        return response()->json([
            'message' => 'Ulasan produk berhasil disimpan.',
            'review' => $review->load(['product', 'customer']),
        ], 201);
    }

    public function toggleVisibility(Request $request, ProductReview $productReview): JsonResponse
    {
        $productReview->update(['is_visible' => ! $productReview->is_visible]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'moderate',
            'module' => 'crm_reviews',
            'description' => "Mengubah visibilitas ulasan #{$productReview->id} menjadi ".($productReview->is_visible ? 'tampil' : 'disembunyikan').'.',
        ]);

        return response()->json([
            'message' => 'Visibilitas ulasan diperbarui.',
            'review' => $productReview,
        ]);
    }
}
