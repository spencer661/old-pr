<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promos = Promotion::latest()->paginate(20);
        return view('promotions.index', compact('promos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required','string','max:255'],
            'customer_type' => ['required','in:all,residential,business'],
            'discount_rate' => ['nullable','numeric','min:0','max:100'],
            'discount_fixed'=> ['nullable','numeric','min:0'],
            'starts_at'     => ['nullable','date'],
            'ends_at'       => ['nullable','date','after_or_equal:starts_at'],
            'is_active'     => ['nullable','boolean'],
        ]);

        Promotion::create([
            'name'          => $data['name'],
            'customer_type' => $data['customer_type'],
            'discount_rate' => $data['discount_rate'] ?? 0,
            'discount_fixed'=> $data['discount_fixed'] ?? 0,
            'starts_at'     => $data['starts_at'] ?? null,
            'ends_at'       => $data['ends_at'] ?? null,
            'is_active'     => (bool)($data['is_active'] ?? true),
        ]);

        return back()->with('success', 'Promotion created.');
    }

    public function toggle(Promotion $promotion)
    {
        $promotion->update(['is_active' => !$promotion->is_active]);
        return back()->with('success', 'Promotion updated.');
    }
}