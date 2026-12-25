<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\ProductPrice;
use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SalesService
{
    public function __construct(private readonly InventoryService $inventoryService) {}

    public function createSale(User $user, array $data): SalesOrder
    {
        return DB::transaction(function () use ($user, $data) {
            $customer = ! empty($data['customer_id'])
                ? Customer::findOrFail($data['customer_id'])
                : Customer::firstOrCreate(
                    ['name' => 'Pelanggan Umum', 'customer_type' => 'umum'],
                    ['registered_at' => now()->toDateString()]
                );
            $today = now()->toDateString();
            $orderNumber = 'SO-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            $subtotal = 0;
            $itemsPayload = [];

            foreach ($data['items'] as $item) {
                $price = $this->resolveActivePrice((int) $item['product_id'], $customer->customer_type, $today);

                if (! $price) {
                    throw ValidationException::withMessages([
                        'items' => ["Harga jual aktif untuk produk #{$item['product_id']} belum tersedia."],
                    ]);
                }

                $qty = (int) $item['qty'];
                $unitPrice = (float) $price->selling_price;
                $discountPercent = (float) ($item['discount_percent'] ?? 0);
                $lineSubtotal = round($qty * $unitPrice * (1 - ($discountPercent / 100)), 2);

                $this->inventoryService->adjustStock(
                    (int) $data['location_id'],
                    (int) $item['product_id'],
                    -$qty,
                    'out',
                    $orderNumber,
                    'Penjualan kasir',
                );

                $subtotal += $lineSubtotal;
                $itemsPayload[] = [
                    'product_id' => $item['product_id'],
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_percent' => $discountPercent,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $salesOrder = SalesOrder::create([
                'order_number' => $orderNumber,
                'customer_id' => $customer->id,
                'customer_branch_id' => $data['customer_branch_id'] ?? null,
                'location_id' => $data['location_id'],
                'user_id' => $user->id,
                'order_date' => now(),
                'status' => 'completed',
            ]);

            $salesOrder->items()->createMany($itemsPayload);

            $taxAmount = round((float) ($data['tax_amount'] ?? 0), 2);
            $totalAmount = round($subtotal + $taxAmount, 2);
            $invoiceNumber = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            Invoice::create([
                'invoice_number' => $invoiceNumber,
                'sales_order_id' => $salesOrder->id,
                'customer_id' => $customer->id,
                'invoice_date' => now(),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_status' => 'unpaid',
            ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'create',
                'module' => 'sales',
                'description' => "Transaksi penjualan {$orderNumber} ({$invoiceNumber}) senilai {$totalAmount}.",
            ]);

            return $salesOrder->load(['customer', 'location', 'user:id,name', 'items.product', 'invoice.payments']);
        });
    }

    public function recordPayment(User $user, Invoice $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($user, $invoice, $data) {
            $lockedInvoice = Invoice::lockForUpdate()->findOrFail($invoice->id);

            if ($lockedInvoice->payment_status === 'paid') {
                throw ValidationException::withMessages([
                    'invoice' => ['Invoice ini sudah lunas.'],
                ]);
            }

            $alreadyPaid = (float) $lockedInvoice->payments()->sum('amount_paid');
            $remaining = max(0, round((float) $lockedInvoice->total_amount - $alreadyPaid, 2));
            $amountPaid = round((float) $data['amount_paid'], 2);
            $changeAmount = max(0, round($amountPaid - $remaining, 2));

            $payment = Payment::create([
                'invoice_id' => $lockedInvoice->id,
                'payment_method' => $data['payment_method'],
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'paid_at' => now(),
            ]);

            if ($alreadyPaid + $amountPaid >= (float) $lockedInvoice->total_amount) {
                $lockedInvoice->update(['payment_status' => 'paid']);
            }

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'payment',
                'module' => 'invoices',
                'description' => "Pembayaran {$data['payment_method']} sebesar {$amountPaid} untuk {$lockedInvoice->invoice_number}.",
            ]);

            return $payment->load('invoice.payments');
        });
    }

    private function resolveActivePrice(int $productId, string $customerType, string $today): ?ProductPrice
    {
        $query = fn (string $type) => ProductPrice::where('product_id', $productId)
            ->where('customer_type', $type)
            ->where('is_active', true)
            ->whereDate('valid_from', '<=', $today)
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', $today))
            ->orderByRaw('CASE WHEN approved_by IS NOT NULL THEN 0 ELSE 1 END')
            ->latest('id')
            ->first();

        return $query($customerType) ?? ($customerType !== 'umum' ? $query('umum') : null);
    }
}
