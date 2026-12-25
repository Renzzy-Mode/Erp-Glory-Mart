<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\SalesService;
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

    public function pay(Request $request, Invoice $invoice): JsonResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:cash,transfer,qris,debit'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
        ]);

        $payment = $this->salesService->recordPayment($request->user(), $invoice, $validated);

        return response()->json([
            'message' => 'Pembayaran berhasil dicatat.',
            'payment' => $payment,
        ], 201);
    }
}
