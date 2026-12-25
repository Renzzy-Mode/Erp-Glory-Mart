<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\ProductPrice;
use App\Models\ProductReview;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Services\ReportExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $salesTotal = Invoice::query()
            ->when($from, fn ($q) => $q->whereDate('invoice_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('invoice_date', '<=', $to))
            ->sum('total_amount');

        $purchasesTotal = PurchaseOrder::query()
            ->where('status', '!=', 'cancelled')
            ->when($from, fn ($q) => $q->whereDate('order_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('order_date', '<=', $to))
            ->sum('total_amount');

        return response()->json([
            'kpis' => [
                'total_sales' => number_format((float) $salesTotal, 2, '.', ''),
                'total_purchases' => number_format((float) $purchasesTotal, 2, '.', ''),
                'low_stock_count' => Stock::whereColumn('quantity', '<=', 'min_stock')->count(),
                'total_customers' => Customer::count(),
                'unpaid_invoices_count' => Invoice::where('payment_status', 'unpaid')->count(),
            ],
        ]);
    }

    public function stockReport(Request $request): JsonResponse
    {
        $stocks = Stock::with(['product.category', 'location'])
            ->when($request->query('location_id'), fn ($q, $lid) => $q->where('location_id', $lid))
            ->get()
            ->map(fn (Stock $stock) => [
                'id' => $stock->id,
                'sku' => $stock->product?->sku,
                'barcode' => $stock->product?->barcode,
                'product_name' => $stock->product?->name,
                'category' => $stock->product?->category?->name,
                'location' => $stock->location?->name,
                'quantity' => $stock->quantity,
                'min_stock' => $stock->min_stock,
                'status' => $stock->quantity <= $stock->min_stock ? 'Perlu Dipesan' : 'Aman',
            ]);

        $recentMovements = StockMovement::with(['product:id,name,sku', 'location:id,name'])
            ->when($request->query('location_id'), fn ($q, $lid) => $q->where('location_id', $lid))
            ->when($request->query('from'), fn ($q, $f) => $q->whereDate('created_at', '>=', $f))
            ->when($request->query('to'), fn ($q, $t) => $q->whereDate('created_at', '<=', $t))
            ->latest('created_at')
            ->limit(50)
            ->get();

        return response()->json([
            'stocks' => $stocks,
            'recent_movements' => $recentMovements,
        ]);
    }

    public function purchasingReport(Request $request): JsonResponse
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $orders = PurchaseOrder::with(['supplier:id,name', 'location:id,name', 'approver:id,name', 'items'])
            ->when($from, fn ($q) => $q->whereDate('order_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('order_date', '<=', $to))
            ->latest('order_date')
            ->get()
            ->map(fn (PurchaseOrder $po) => [
                'id' => $po->id,
                'po_number' => $po->po_number,
                'order_date' => $po->order_date?->toDateString(),
                'supplier' => $po->supplier?->name,
                'location' => $po->location?->name,
                'status' => $po->status,
                'approved_by' => $po->approver?->name,
                'qty_ordered' => (int) $po->items->sum('qty_ordered'),
                'qty_received' => (int) $po->items->sum('qty_received'),
                'total_amount' => number_format((float) $po->total_amount, 2, '.', ''),
            ]);

        return response()->json([
            'summary' => [
                'total_po' => $orders->count(),
                'total_value' => number_format((float) $orders->sum('total_amount'), 2, '.', ''),
            ],
            'orders' => $orders,
        ]);
    }

    public function customerPriceReport(): JsonResponse
    {
        $today = now()->toDateString();

        $customers = Customer::with(['branches', 'invoices', 'salesOrders'])
            ->get()
            ->map(fn (Customer $customer) => [
                'id' => $customer->id,
                'name' => $customer->name,
                'customer_type' => $customer->customer_type,
                'phone_wa' => $customer->branches->first()?->phone_wa,
                'transaction_count' => $customer->salesOrders->count(),
                'total_spent' => number_format((float) $customer->invoices->sum('total_amount'), 2, '.', ''),
                'last_visit' => $customer->salesOrders->max('order_date'),
            ]);

        $activePrices = ProductPrice::with('product:id,sku,name')
            ->where('is_active', true)
            ->whereDate('valid_from', '<=', $today)
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', $today))
            ->get();

        return response()->json([
            'customers' => $customers,
            'active_prices' => $activePrices,
        ]);
    }

    public function reviewReport(Request $request): JsonResponse
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $reviews = ProductReview::with(['product:id,sku,name', 'customer:id,name'])
            ->when($from, fn ($q) => $q->whereDate('reviewed_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('reviewed_at', '<=', $to))
            ->latest('reviewed_at')
            ->get();

        $byCategory = $reviews->groupBy('feedback_category')->map->count();

        return response()->json([
            'summary' => [
                'total_reviews' => $reviews->count(),
                'average_rating' => $reviews->count() ? round((float) $reviews->avg('rating'), 2) : 0,
                'by_category' => $byCategory,
            ],
            'reviews' => $reviews,
        ]);
    }

    public function salesMarginReport(Request $request): JsonResponse
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $orders = SalesOrder::query()
            ->where('status', 'completed')
            ->when($from, fn ($q) => $q->whereDate('order_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('order_date', '<=', $to))
            ->pluck('id');

        $items = SalesOrderItem::with('product:id,sku,name,last_purchase_price')
            ->whereIn('sales_order_id', $orders)
            ->get();

        $revenue = (float) $items->sum('subtotal');
        $estimatedCogs = (float) $items->sum(
            fn (SalesOrderItem $item) => $item->qty * (float) ($item->product?->last_purchase_price ?? 0)
        );
        $grossMargin = round($revenue - $estimatedCogs, 2);

        return response()->json([
            'summary' => [
                'transaction_count' => $orders->count(),
                'total_revenue' => number_format($revenue, 2, '.', ''),
                'estimated_cogs' => number_format($estimatedCogs, 2, '.', ''),
                'estimated_gross_margin' => number_format($grossMargin, 2, '.', ''),
            ],
        ]);
    }

    public function export(Request $request, string $type, ReportExportService $exportService): StreamedResponse|JsonResponse
    {
        return match ($type) {
            'stocks' => $exportService->streamCsv(
                'laporan-stok.csv',
                ['SKU', 'Barcode', 'Produk', 'Kategori', 'Lokasi', 'Qty', 'Min Stok', 'Status'],
                collect($this->stockReport($request)->getData(true)['stocks'])->map(fn ($r) => [
                    $r['sku'], $r['barcode'], $r['product_name'], $r['category'], $r['location'], $r['quantity'], $r['min_stock'], $r['status'],
                ])
            ),
            'purchasing' => $exportService->streamCsv(
                'laporan-pembelian.csv',
                ['No PO', 'Tanggal', 'Supplier', 'Lokasi', 'Status', 'Qty Dipesan', 'Qty Diterima', 'Total'],
                collect($this->purchasingReport($request)->getData(true)['orders'])->map(fn ($r) => [
                    $r['po_number'], $r['order_date'], $r['supplier'], $r['location'], $r['status'], $r['qty_ordered'], $r['qty_received'], $r['total_amount'],
                ])
            ),
            'customers-prices' => $exportService->streamCsv(
                'laporan-pelanggan.csv',
                ['Nama', 'Tipe', 'No WA', 'Jumlah Transaksi', 'Total Belanja', 'Kunjungan Terakhir'],
                collect($this->customerPriceReport()->getData(true)['customers'])->map(fn ($r) => [
                    $r['name'], $r['customer_type'], $r['phone_wa'], $r['transaction_count'], $r['total_spent'], $r['last_visit'],
                ])
            ),
            'reviews' => $exportService->streamCsv(
                'laporan-review.csv',
                ['Produk', 'Pelanggan', 'Rating', 'Kategori', 'Ulasan', 'Tanggal'],
                collect($this->reviewReport($request)->getData(true)['reviews'])->map(fn ($r) => [
                    $r['product']['name'] ?? '-', $r['customer']['name'] ?? '-', $r['rating'], $r['feedback_category'], $r['review_text'], $r['reviewed_at'],
                ])
            ),
            'sales-margin' => $exportService->streamCsv(
                'laporan-penjualan-margin.csv',
                ['Jumlah Transaksi', 'Total Omzet', 'Estimasi HPP', 'Estimasi Margin Kotor'],
                [array_values($this->salesMarginReport($request)->getData(true)['summary'])]
            ),
            default => response()->json(['message' => 'Tipe laporan tidak valid.'], 404),
        };
    }
}
