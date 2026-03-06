<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\CustomerController;
use App\Mail\ReminderMail;
use App\Models\Invoice;
use App\Http\Controllers\TariffController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\ContractController;

Route::get('/', fn () => redirect()->route('invoices.index'));

// Invoices
Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');

Route::post('/invoices/generate-monthly', [InvoiceController::class, 'generateMonthly'])
    ->name('invoices.generateMonthly');

Route::get('/invoices/{invoice}/pdf/preview', [InvoiceController::class, 'pdfPreview'])
    ->name('invoices.pdfPreview');

Route::get('/invoices/{invoice}/preview-email', [InvoiceController::class, 'previewEmail'])
    ->name('invoices.previewEmail');

// ✅ Payment page (for the "Pay Now" button in reminder email)
Route::get('/invoices/{invoice}/pay', [InvoiceController::class, 'pay'])
    ->name('invoices.pay');


// ✅ Reminders (manual button)
Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
Route::post('/reminders/send', [ReminderController::class, 'sendReminders'])->name('reminders.send');

// Reminder email preview
Route::get('/reminders/{invoice}/preview', function (Invoice $invoice) {
    $invoice->load('customer'); // ensure customer is loaded for the email view
    return new ReminderMail($invoice);
})->name('reminders.preview');


// Customers
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
Route::get('/customers/report', [CustomerController::class, 'report'])
    ->name('customers.report');

// Tariffs
Route::get('/tariffs', [TariffController::class, 'index'])->name('tariffs.index');
Route::post('/tariffs', [TariffController::class, 'store'])->name('tariffs.store');
Route::post('/tariffs/{tariff}/toggle', [TariffController::class, 'toggle'])->name('tariffs.toggle');

// Promotions
Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
Route::post('/promotions', [PromotionController::class, 'store'])->name('promotions.store');
Route::post('/promotions/{promotion}/toggle', [PromotionController::class, 'toggle'])->name('promotions.toggle');

// Contracts
Route::get('/contracts', [ContractController::class, 'index'])->name('contracts.index');
Route::post('/customers/{customer}/contracts/upload', [ContractController::class, 'upload'])->name('contracts.upload');
Route::get('/contracts/{contract}/download', [ContractController::class, 'download'])->name('contracts.download');
Route::post('/contracts/{contract}/send', [ContractController::class, 'send'])->name('contracts.send');