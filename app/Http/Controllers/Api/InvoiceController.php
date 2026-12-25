<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Invoice;
use App\Services\ReportExportService;
use App\Services\SalesService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private readonly SalesService $salesService) {}

    public function index(Request $request): JsonResponse
    {
        $invoices = Invoice::with(['customer', 'salesOrder.items.product', 'payments'])
            ->when($request->query('payment_status'), fn ($q, $s) => $q->where('payment_status', $s))
            ->latest('id')
            ->paginate(20);

        return response()->json($invoices);
    }

    public function show(Invoice $invoice): JsonResponse
    {
        return response()->json([
            'invoice' => $invoice->load(['customer.branches', 'salesOrder.items.product', 'payments']),
        ]);
    }

    public function print(Invoice $invoice, ReportExportService $exportService): View
    {
        return $exportService->renderInvoicePrint($invoice);
    }

    public function pay(StorePaymentRequest $request, Invoice $invoice): JsonResponse
    {
        $payment = $this->salesService->recordPayment($request->user(), $invoice, $request->validated());

        return response()->json([
            'message' => 'Pembayaran berhasil dicatat.',
            'payment' => $payment,
        ], 201);
    }
}
