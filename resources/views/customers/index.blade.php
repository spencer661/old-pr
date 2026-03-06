@extends('layouts.app')

@section('content')
<h2>Customers</h2>

@if(session('success'))
    <div style="padding:10px; border:1px solid #28a745; color:#155724; margin:10px 0;">
        {{ session('success') }}
    </div>
@endif

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Active</th>
        <th>Defaults</th>
        <th>Action</th>
    </tr>

    @foreach($customers as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->firstname }} {{ $c->lastname }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->is_active ? 'Yes' : 'No' }}</td>
            <td>
                Cons: {{ number_format($c->default_consumption, 2) }},
                PPU: {{ number_format($c->default_price_per_unit, 4) }},
                VAT: {{ number_format($c->default_vat, 2) }}%
            </td>
            <td>
                <a href="{{ route('customers.edit', $c) }}">Edit Billing</a>
            </td>
        </tr>
    @endforeach
</table>

<div style="margin-top: 10px;">
    {{ $customers->links() }}
</div>
@endsection