<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ReminderController extends Controller
{
    public function index()
    {
        // Show overdue, unpaid invoices that are eligible for reminder
        $invoices = Invoice::with('customer')
            ->unpaid()
            ->whereDate('due_date', '<', now())
            ->whereHas('customer', function ($q) {
                $q->whereNotNull('email')->where('email', '!=', '');
            })
            ->where(function ($q) {
                $q->whereNull('last_reminded_at')
                  ->orWhere('last_reminded_at', '<=', now()->subDays(7));
            })
            ->latest()
            ->paginate(20);

        return view('reminders.index', compact('invoices'));
    }

    public function sendReminders(Request $request)
    {
        // ✅ Use the same logic as the scheduler 
        Artisan::call('invoices:send-reminders');

        return redirect()
            ->route('reminders.index')
            ->with('success', 'Reminder emails sent successfully.');
    }
}