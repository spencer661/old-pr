<?php

namespace App\Http\Controllers;

use App\Mail\ContractMail;
use App\Models\Contract;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ContractController extends Controller
{
    public function index()
    {
        $customers = Customer::with('contracts')->orderBy('id')->paginate(20);
        return view('contracts.index', compact('customers'));
    }

    public function upload(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'title' => ['nullable','string','max:255'],
            'file'  => ['required','file','mimes:pdf','max:5120'],
        ]);

        $file = $data['file'];
        $path = $file->store('contracts', 'public');

        Contract::create([
            'customer_id'   => $customer->id,
            'title'         => $data['title'] ?? 'Electricity Contract',
            'file_path'     => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);

        return back()->with('success', 'Contract uploaded.');
    }

    public function download(Contract $contract)
    {
        if (!Storage::disk('public')->exists($contract->file_path)) {
            return back()->with('error', 'Contract file not found on server.');
        }

        return Storage::disk('public')->download(
            $contract->file_path,
            $contract->original_name ?? basename($contract->file_path)
        );
    }

    public function send(Contract $contract)
    {
        $contract->load('customer');

        if (!$contract->customer?->email) {
            return back()->with('error', 'Customer has no email.');
        }

        Mail::to($contract->customer->email)->send(new ContractMail($contract));

        $contract->update(['sent_at' => now()]);

        return back()->with('success', 'Contract sent.');
    }
}