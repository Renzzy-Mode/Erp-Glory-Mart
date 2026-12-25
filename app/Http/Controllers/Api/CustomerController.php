<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerBranch;
use App\Models\CustomerContact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'customers' => Customer::with(['branches', 'contacts'])->paginate(20),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'customer_type' => ['required', 'in:umum,member,grosir'],
            'registered_at' => ['required', 'date'],
        ]);

        return response()->json(['customer' => Customer::create($validated)], 201);
    }

    public function show(Customer $customer): JsonResponse
    {
        return response()->json(['customer' => $customer->load(['branches', 'contacts'])]);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'customer_type' => ['sometimes', 'in:umum,member,grosir'],
            'registered_at' => ['sometimes', 'date'],
        ]);

        $customer->update($validated);

        return response()->json(['customer' => $customer]);
    }

    public function storeBranch(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate([
            'address' => ['required', 'string'],
            'phone_wa' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $branch = CustomerBranch::create([
            'customer_id' => $customer->id,
            ...$validated,
        ]);

        return response()->json(['branch' => $branch], 201);
    }

    public function storeContact(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
        ]);

        $contact = CustomerContact::create([
            'customer_id' => $customer->id,
            ...$validated,
        ]);

        return response()->json(['contact' => $contact], 201);
    }

    public function history(Customer $customer): JsonResponse
    {
        $salesOrders = $customer->salesOrders()
            ->with(['items.product', 'items.review', 'invoice.payments'])
            ->latest('order_date')
            ->get();

        $totalSpent = (float) $customer->invoices()->sum('total_amount');
        $lastVisit = $salesOrders->first()?->order_date;

        return response()->json([
            'customer' => $customer->load(['branches', 'contacts']),
            'summary' => [
                'transaction_count' => $salesOrders->count(),
                'total_spent' => number_format($totalSpent, 2, '.', ''),
                'last_visit' => $lastVisit,
            ],
            'sales_orders' => $salesOrders,
        ]);
    }
}
