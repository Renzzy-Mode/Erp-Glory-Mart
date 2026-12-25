<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiveGoodsRequest;
use App\Http\Requests\StorePurchaseOrderRequest;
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

    public function store(StorePurchaseOrderRequest $request): JsonResponse
    {
        $po = $this->purchasingService->createPurchaseOrder($request->user(), $request->validated());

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

    public function receive(ReceiveGoodsRequest $request): JsonResponse
    {
        $receipt = $this->purchasingService->receiveGoods($request->user(), $request->validated());

        return response()->json([
            'message' => 'Penerimaan barang berhasil dicatat.',
            'goods_receipt' => $receipt,
        ], 201);
    }
}
