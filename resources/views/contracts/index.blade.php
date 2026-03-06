@extends('layouts.app')

@section('content')
<h2>Contracts</h2>

@foreach($customers as $customer)
    <div style="border:1px solid #ccc; padding:12px; margin:12px 0;">
        <h4>{{ $customer->firstname }} {{ $customer->lastname }} ({{ $customer->email }})</h4>

        <form method="POST" action="{{ route('contracts.upload', $customer) }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="title" placeholder="Contract title (optional)">
            <input type="file" name="file" accept="application/pdf" required>
            <button type="submit">Upload</button>
        </form>

        @if($customer->contracts->isEmpty())
            <p>No contracts uploaded.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>File</th>
                        <th>Sent At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($customer->contracts as $c)
                    <tr>
                        <td>{{ $c->title }}</td>
                        <td>{{ $c->original_name ?? basename($c->file_path) }}</td>
                        <td>{{ optional($c->sent_at)->format('Y-m-d H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('contracts.download', $c) }}" target="_blank">Download</a>

                            <form method="POST" action="{{ route('contracts.send', $c) }}" style="display:inline;">
                                @csrf
                                <button type="submit">Send Email</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endforeach

{{ $customers->links() }}
@endsection