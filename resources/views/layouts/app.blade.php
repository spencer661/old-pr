<!DOCTYPE html>
<html>
<head>
    <title>Electricity Billing System</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #f4f4f4; }
        a { margin-right: 10px; }
    </style>
</head>
<body>

<h1>Electricity Billing System</h1>

<nav>
    <a href="{{ route('invoices.index') }}">Invoices</a>
    <a href="{{ route('invoices.create') }}">Create Invoice</a>
    <a href="{{ route('customers.index') }}">Customers</a>
    <a href="{{ route('tariffs.index') }}">Tariffs</a>
    <a href="{{ route('promotions.index') }}">Promotions</a>
    <a href="{{ route('contracts.index') }}">Contracts</a>

    {{-- ✅ NEW: Tracking dashboard --}}
    <a href="{{ route('customers.report') }}">Customer Report</a>
    <a href="{{ route('reminders.index') }}">Send Reminders</a>
</nav>

<hr>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color: red">{{ session('error') }}</p>
@endif

@yield('content')

</body>
</html>