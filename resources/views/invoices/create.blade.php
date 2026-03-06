@extends('layouts.app')

@section('content')
    <h2>Generate Monthly Invoices</h2>

    @if(session('success'))
        <div style="padding:10px; border:1px solid #28a745; color:#155724; margin:10px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:10px; border:1px solid #dc3545; color:#721c24; margin:10px 0;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('invoices.generateMonthly') }}">
        @csrf

        <div style="margin: 12px 0;">
            <label for="month"><strong>Billing Month</strong></label><br>
            <select name="month" id="month" required>
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ (int)old('month', now()->month) === $m ? 'selected' : '' }}>
                        {{ sprintf('%02d', $m) }} - {{ date('F', mktime(0,0,0,$m,1)) }}
                    </option>
                @endfor
            </select>
            @error('month') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div style="margin: 12px 0;">
            <label for="year"><strong>Billing Year</strong></label><br>
            <input type="number" name="year" id="year" value="{{ old('year', now()->year) }}" required>
            @error('year') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div style="margin: 12px 0;">
            <label for="dueDays"><strong>Due in (days)</strong></label><br>
            <input type="number" name="dueDays" id="dueDays" value="{{ old('dueDays', 14) }}" required>
            @error('dueDays') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Generate & Send Invoices</button>
    </form>

    <hr>

    <p style="margin-top: 10px;">
        This will create invoices for <strong>all active customers</strong> and email them automatically.
    </p>
@endsection