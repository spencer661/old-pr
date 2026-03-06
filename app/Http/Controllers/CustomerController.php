<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('id')->paginate(20);
        return view('customers.index', compact('customers'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'default_consumption'    => ['required', 'numeric', 'min:0'],
            'default_price_per_unit' => ['required', 'numeric', 'min:0'],
            'default_vat'            => ['required', 'numeric', 'min:0', 'max:100'],
            'is_active'              => ['nullable', 'boolean'],
        ]);

        $customer->update([
            'default_consumption'    => $validated['default_consumption'],
            'default_price_per_unit' => $validated['default_price_per_unit'],
            'default_vat'            => $validated['default_vat'],
            'is_active'              => (bool) ($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer billing settings updated.');
    }

    /**
     * ✅ Tracking page:
     * Shows each customer with all invoices + payment status + reminders + late fees.
     */
    public function report()
    {
        $customers = Customer::query()
            ->with(['invoices' => function ($q) {
                $q->latest('issue_date');
            }])
            ->orderBy('id')
            ->paginate(10);

        return view('customers.report', compact('customers'));
    }
}