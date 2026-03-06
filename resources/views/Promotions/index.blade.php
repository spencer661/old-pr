@extends('layouts.app')

@section('content')
<h2>Promotions</h2>

<p>
    Promotions allow you to apply <strong>discounts</strong> automatically during invoice generation.
    You can target <strong>all</strong>, <strong>residential</strong>, or <strong>business</strong> customers.
</p>

<hr>

<h3>Add New Promotion</h3>

<form method="POST" action="{{ route('promotions.store') }}">
    @csrf

    <p>
        <label>Name:</label><br>
        <input type="text" name="name" required>
    </p>

    <p>
        <label>Customer Type:</label><br>
        <select name="customer_type" required>
            <option value="all">All</option>
            <option value="residential">Residential</option>
            <option value="business">Business</option>
        </select>
    </p>

    <p>
        <label>Discount % (optional):</label><br>
        <input type="number" step="0.01" name="discount_rate" placeholder="e.g. 10">
    </p>

    <p>
        <label>Fixed Discount € (optional):</label><br>
        <input type="number" step="0.01" name="discount_fixed" placeholder="e.g. 5">
    </p>

    <p>
        <label>Start Date (optional):</label><br>
        <input type="date" name="starts_at">
    </p>

    <p>
        <label>End Date (optional):</label><br>
        <input type="date" name="ends_at">
    </p>

    <p>
        <label>
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>
    </p>

    <button type="submit">Create Promotion</button>
</form>

<hr>

<h3>Existing Promotions</h3>

@if($promos->isEmpty())
    <p>No promotions created yet.</p>
@else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Discount %</th>
                <th>Fixed €</th>
                <th>Start</th>
                <th>End</th>
                <th>Active</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($promos as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ ucfirst($p->customer_type) }}</td>
                    <td>{{ number_format((float)$p->discount_rate, 2) }}</td>
                    <td>{{ number_format((float)$p->discount_fixed, 2) }}</td>
                    <td>{{ $p->starts_at?->format('Y-m-d') ?? '-' }}</td>
                    <td>{{ $p->ends_at?->format('Y-m-d') ?? '-' }}</td>
                    <td>{{ $p->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <form method="POST" action="{{ route('promotions.toggle', $p) }}">
                            @csrf
                            <button type="submit">
                                {{ $p->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:10px;">
        {{ $promos->links() }}
    </div>
@endif

@endsection