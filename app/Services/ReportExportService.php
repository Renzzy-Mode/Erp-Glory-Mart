<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportService
{
    public function streamCsv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function renderInvoicePrint(Invoice $invoice): View
    {
        return view('invoices.print', [
            'invoice' => $invoice->load(['customer.branches', 'salesOrder.items.product', 'payments']),
        ]);
    }
}
