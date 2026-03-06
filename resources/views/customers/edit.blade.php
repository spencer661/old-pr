@extends('layouts.app')

@section('content')
<h2>Edit Billing Defaults (Customer #{{ $customer->id }})</h2>

<p>
    <strong>{{ $customer->firstname }} {{ $customer->lastname }}</strong><br>
    {{ $customer->email }}
</p>

<form method="POST" action="{{ route('customers.update', $customer) }}">
    @csrf
    @method('PUT')

    <div style="margin: 12px 0;">
        <label><strong>Default Consumption</strong></label><br>
        <input type="number" step="0.01" name="default_consumption"
               value="{{ old('default_consumption', $customer->default_consumption) }}" required>
        @error('default_consumption') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <div style="margin: 12px 0;">
        <label><strong>Default Price Per Unit</strong></label><br>
        <input type="number" step="0.0001" name="default_price_per_unit"
               value="{{ old('default_price_per_unit', $customer->default_price_per_unit) }}" required>
        @error('default_price_per_unit') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <div style="margin: 12px 0;">
        <label><strong>Default VAT (%)</strong></label><br>
        <input type="number" step="0.01" name="default_vat"
               value="{{ old('default_vat', $customer->default_vat) }}" required>
        @error('default_vat') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <div style="margin: 12px 0;">
        <label>
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $customer->is_active) ? 'checked' : '' }}>
            <strong>Active customer</strong>
        </label>
    </div>

    <button type="submit">Save</button>
    <span style="margin:0 8px;">|</span>
    <a href="{{ route('customers.index') }}">Back</a>
</form>
@endsection