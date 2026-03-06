<?php

namespace App\Http\Controllers;

use App\Models\Tariff;
use Illuminate\Http\Request;

class TariffController extends Controller
{
    public function index()
    {
        $tariffs = Tariff::latest()->paginate(20);
        return view('tariffs.index', compact('tariffs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required','string','max:255'],
            'customer_type' => ['required','in:residential,business'],
            'price_per_unit'=> ['required','numeric','min:0'],
            'vat'           => ['required','numeric','min:0','max:100'],
            'is_active'     => ['nullable','boolean'],
        ]);

        Tariff::create([
            'name'          => $data['name'],
            'customer_type' => $data['customer_type'],
            'price_per_unit'=> $data['price_per_unit'],
            'vat'           => $data['vat'],
            'is_active'     => (bool)($data['is_active'] ?? true),
        ]);

        return back()->with('success', 'Tariff created.');
    }

    public function toggle(Tariff $tariff)
    {
        $tariff->update(['is_active' => !$tariff->is_active]);
        return back()->with('success', 'Tariff updated.');
    }
}