<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchasingService
{
    public function __construct(private readonly InventoryService $inventoryService) {}

    public function createPurchaseOrder(User $user, array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($user, $data) {
            $poNumber = 'PO-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            $totalAmount = 0;
            $itemsPayload = [];

            foreach ($data['items'] as $item) {
                $subtotal = round($item['qty_ordered'] * $item['unit_cost'], 2);
                $totalAmount += $subtotal;
                $itemsPayload[] = [
                    'product_id' => $item['product_id'],
                    'qty_ordered' => $item['qty_ordered'],
                    'qty_received' => 0,
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $subtotal,
                ];
            }

            $po = PurchaseOrder::create([
                'po_number' => $poNumber,
                'supplier_id' => $data['supplier_id'],
                'location_id' => $data['location_id'],
                'created_by' => $user->id,
                'order_date' => $data['order_date'],
                'status' => ($data['status'] ?? 'pending_approval') === 'draft' ? 'draft' : 'pending_approval',
                'total_amount' => $totalAmount,
            ]);

            $po->items()->createMany($itemsPayload);

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'create',
                'module' => 'purchasing',
                'description' => "Membuat PO {$po->po_number} senilai {$totalAmount}.",
            ]);

            return $po->load(['supplier', 'location', 'creator:id,name', 'items.product']);
        });
    }

    public function approvePurchaseOrder(User $user, PurchaseOrder $po): PurchaseOrder
    {
        if ($po->status !== 'pending_approval') {
            throw ValidationException::withMessages([
                'status' => ['Hanya PO berstatus pending_approval yang dapat disetujui.'],
            ]);
        }

        if ($po->created_by === $user->id && ! $user->hasRole('admin_sistem')) {
            throw ValidationException::withMessages([
                'approved_by' => ['Segregation of Duties: pembuat PO tidak dapat menyetujui PO sendiri.'],
            ]);
        }

        $po->update([
            'approved_by' => $user->id,
            'status' => 'ordered',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'approve',
            'module' => 'purchasing',
            'description' => "Menyetujui PO {$po->po_number}.",
        ]);

        return $po->fresh(['supplier', 'location', 'creator:id,name', 'approver:id,name', 'items.product']);
    }

    public function receiveGoods(User $user, array $data): GoodsReceipt
    {
        return DB::transaction(function () use ($user, $data) {
            $item = PurchaseOrderItem::with(['purchaseOrder.items', 'product'])
                ->lockForUpdate()
                ->findOrFail($data['purchase_order_item_id']);

            $po = $item->purchaseOrder;

            if (! in_array($po->status, ['ordered', 'partial'], true)) {
                throw ValidationException::withMessages([
                    'status' => ['Barang hanya dapat diterima untuk PO berstatus ordered atau partial.'],
                ]);
            }

            $qty = (int) $data['qty_received'];

            if ($item->qty_received + $qty > $item->qty_ordered) {
                throw ValidationException::withMessages([
                    'qty_received' => ['Jumlah terima melebihi sisa pesanan PO.'],
                ]);
            }

            $grnNumber = 'GRN-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            $receipt = GoodsReceipt::create([
                'grn_number' => $grnNumber,
                'purchase_order_item_id' => $item->id,
                'received_by' => $user->id,
                'qty_received' => $qty,
                'delivery_date' => $data['delivery_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $item->increment('qty_received', $qty);

            $this->inventoryService->adjustStock(
                $po->location_id,
                $item->product_id,
                $qty,
                'in',
                $grnNumber,
                $data['notes'] ?? "Penerimaan barang PO {$po->po_number}",
            );

            $item->product->update(['last_purchase_price' => $item->unit_cost]);

            $allReceived = $po->items()->get()->every(
                fn (PurchaseOrderItem $poItem) => $poItem->qty_received >= $poItem->qty_ordered
            );

            $po->update(['status' => $allReceived ? 'completed' : 'partial']);

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'receive',
                'module' => 'purchasing',
                'description' => "Menerima {$qty} unit produk #{$item->product_id} via {$grnNumber} (PO {$po->po_number}).",
            ]);

            return $receipt->load(['purchaseOrderItem.purchaseOrder', 'purchaseOrderItem.product', 'receiver:id,name']);
        });
    }
}
