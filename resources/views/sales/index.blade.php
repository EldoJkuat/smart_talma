@extends('layouts.app')

@section('content')
    <div class="hero">
        <h1>Sales</h1>
        <div class="actions">
            <a class="btn" href="{{ route('sales.create') }}">New Sale</a>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Invoice</th>
                <th>Branch</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_no }}</a></td>
                    <td>{{ $sale->branch?->name }}</td>
                    <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                    <td>KES {{ number_format($sale->total_amount, 2) }}</td>
                    <td>KES {{ number_format($sale->paid_amount, 2) }}</td>
                    <td>KES {{ number_format($sale->balance, 2) }}</td>
                    <td>{{ ucfirst($sale->payment_status) }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No sales recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
