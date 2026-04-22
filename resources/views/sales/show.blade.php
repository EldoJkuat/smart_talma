@extends('layouts.app')

@section('content')
    <div class="hero">
        <p class="muted">Invoice {{ $sale->invoice_no }}</p>
        <h1>Sale Details</h1>
        <p class="muted">{{ $sale->branch?->name }} | {{ $sale->customer?->name ?? 'Walk-in customer' }}</p>
        <div class="actions">
            <a class="btn" href="{{ route('sales.receipt', $sale) }}" target="_blank" rel="noopener">Print Receipt</a>
        </div>
    </div>

    <div class="grid">
        <div class="card">
            <p class="muted">Total</p>
            <p class="metric">KES {{ number_format($sale->total_amount, 2) }}</p>
        </div>
        <div class="card">
            <p class="muted">Paid</p>
            <p class="metric">KES {{ number_format($sale->paid_amount, 2) }}</p>
        </div>
        <div class="card">
            <p class="muted">Balance</p>
            <p class="metric">KES {{ number_format($sale->balance, 2) }}</p>
        </div>
    </div>

    @if ($sale->payment_method === 'mpesa' && $sale->mpesaIntent)
        <div class="card" style="margin-top: 16px;">
            <h2>M-Pesa Payment</h2>
            <p class="muted" style="margin: 8px 0 16px;">
                Flow: {{ strtoupper($sale->mpesaIntent->flow) }} |
                Status: {{ ucfirst(str_replace('_', ' ', $sale->mpesaIntent->status)) }} |
                Requested: KES {{ number_format($sale->mpesaIntent->requested_amount, 2) }}
            </p>

            @if ($sale->mpesaIntent->flow === 'stk' && $sale->mpesaIntent->status !== 'confirmed')
                <form method="POST" action="{{ route('sales.mpesa.stk', $sale) }}" class="actions">
                    @csrf
                    <button type="submit">Send STK Push Again</button>
                </form>
            @endif

            @if ($sale->mpesaIntent->flow === 'till' && $sale->mpesaIntent->status !== 'confirmed')
                <form method="POST" action="{{ route('sales.mpesa.till.verify', $sale) }}" style="margin-top: 16px;">
                    @csrf
                    <div class="form-grid">
                        <label>
                            M-Pesa Reference
                            <input type="text" name="reference" required>
                        </label>
                        <label>
                            Amount Received
                            <input type="number" step="0.01" name="amount" value="{{ $sale->mpesaIntent->requested_amount }}" required>
                        </label>
                        <label>
                            Customer Phone
                            <input type="text" name="phone_number" value="{{ $sale->mpesaIntent->phone_number }}">
                        </label>
                    </div>
                    <div class="actions">
                        <button type="submit">Verify Till Payment</button>
                    </div>
                </form>
            @endif
        </div>
    @endif

    <div class="card" style="margin-top: 16px;">
        <h2>Items</h2>
        <table>
            <thead>
            <tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>
            </thead>
            <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product?->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>KES {{ number_format($item->price, 2) }}</td>
                    <td>KES {{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top: 16px;">
        <h2>Payments</h2>
        <table>
            <thead>
            <tr><th>Method</th><th>Amount</th><th>Reference</th></tr>
            </thead>
            <tbody>
            @forelse ($sale->payments as $payment)
                <tr>
                    <td>{{ strtoupper($payment->payment_method) }}</td>
                    <td>KES {{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->reference ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No payment recorded.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
