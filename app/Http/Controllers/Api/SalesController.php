<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesOrder;
use App\Services\SalesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function __construct(private readonly SalesService $salesService) {}

    public function index(Request $request): JsonResponse
    {
        $orders = SalesOrder::with(['customer', 'location', 'user:id,name', 'items.product', 'invoice.payments'])
            ->when($request->query('customer_id'), fn ($q, $cid) => $q->where('customer_id', $cid))
            ->latest('id')
            ->paginate(20);

        return response()->json($orders);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_branch_id' => ['nullable', 'integer', 'exists:customer_branches,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'tax_amount' => ['sometimes', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.discount_percent' => ['sometimes', 'numeric', 'min:0', 'max:100'],
        ]);

        $salesOrder = $this->salesService->createSale($request->user(), $validated);

        return response()->json(['sales_order' => $salesOrder], 201);
    }

    public function show(SalesOrder $salesOrder): JsonResponse
    {
        return response()->json([
            'sales_order' => $salesOrder->load(['customer.branches', 'location', 'user:id,name', 'items.product', 'invoice.payments']),
        ]);
    }
}
