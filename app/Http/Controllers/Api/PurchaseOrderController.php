<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Services\PurchasingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function __construct(private readonly PurchasingService $purchasingService) {}

    public function index(Request $request): JsonResponse
    {
        $orders = PurchaseOrder::with(['supplier', 'location', 'creator:id,name', 'approver:id,name', 'items.product'])
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->paginate(20);

        return response()->json($orders);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'order_date' => ['required', 'date'],
            'status' => ['sometimes', 'in:draft,pending_approval'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.qty_ordered' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $po = $this->purchasingService->createPurchaseOrder($request->user(), $validated);

        return response()->json(['purchase_order' => $po], 201);
    }

    public function show(PurchaseOrder $purchaseOrder): JsonResponse
    {
        return response()->json([
            'purchase_order' => $purchaseOrder->load([
                'supplier',
                'location',
                'creator:id,name',
                'approver:id,name',
                'items.product',
                'items.goodsReceipts.receiver:id,name',
            ]),
        ]);
    }

    public function approve(Request $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        $po = $this->purchasingService->approvePurchaseOrder($request->user(), $purchaseOrder);

        return response()->json([
            'message' => 'PO berhasil disetujui.',
            'purchase_order' => $po,
        ]);
    }

    public function receive(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'purchase_order_item_id' => ['required', 'integer', 'exists:purchase_order_items,id'],
            'qty_received' => ['required', 'integer', 'min:1'],
            'delivery_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $receipt = $this->purchasingService->receiveGoods($request->user(), $validated);

        return response()->json([
            'message' => 'Penerimaan barang berhasil dicatat.',
            'goods_receipt' => $receipt,
        ], 201);
    }
}
