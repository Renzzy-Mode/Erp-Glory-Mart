<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSalesOrderRequest;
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

    public function store(StoreSalesOrderRequest $request): JsonResponse
    {
        $salesOrder = $this->salesService->createSale($request->user(), $request->validated());

        return response()->json(['sales_order' => $salesOrder], 201);
    }

    public function show(SalesOrder $salesOrder): JsonResponse
    {
        return response()->json([
            'sales_order' => $salesOrder->load(['customer.branches', 'location', 'user:id,name', 'items.product', 'invoice.payments']),
        ]);
    }
}
