@extends('layouts.app')

@section('content')
<h2>Tariffs</h2>

<p>
    Tariffs define the <strong>price per unit</strong> and <strong>VAT</strong>
    for <strong>Residential</strong> vs <strong>Business</strong> customers.
</p>

<hr>

<h3>Add New Tariff</h3>

<form method="POST" action="{{ route('tariffs.store') }}">
    @csrf

    <p>
        <label>Name:</label><br>
        <input type="text" name="name" required>
    </p>

    <p>
        <label>Customer Type:</label><br>
        <select name="customer_type" required>
            <option value="residential">Residential</option>
            <option value="business">Business</option>
        </select>
    </p>

    <p>
        <label>Price per Unit:</label><br>
        <input type="number" step="0.0001" name="price_per_unit" required>
    </p>

    <p>
        <label>VAT (%):</label><br>
        <input type="number" step="0.01" name="vat" value="21" required>
    </p>

    <p>
        <label>
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>
    </p>

    <button type="submit">Create Tariff</button>
</form>

<hr>

<h3>Existing Tariffs</h3>

@if($tariffs->isEmpty())
    <p>No tariffs created yet.</p>
@else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Customer Type</th>
                <th>Price per Unit</th>
                <th>VAT</th>
                <th>Active</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($tariffs as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->name }}</td>
                    <td>{{ ucfirst($t->customer_type) }}</td>
                    <td>{{ number_format((float)$t->price_per_unit, 4) }}</td>
                    <td>{{ number_format((float)$t->vat, 2) }}%</td>
                    <td>{{ $t->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <form method="POST" action="{{ route('tariffs.toggle', $t) }}">
                            @csrf
                            <button type="submit">
                                {{ $t->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:10px;">
        {{ $tariffs->links() }}
    </div>
@endif
@endsection