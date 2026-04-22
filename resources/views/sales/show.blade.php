@extends('layouts.app')

@section('content')
    @php
        $paymentClass = $sale->balance <= 0 ? 'success' : ($sale->paid_amount > 0 ? 'warning' : 'danger');
        $paymentText = $sale->balance <= 0 ? 'Fully paid' : ($sale->paid_amount > 0 ? 'Partially paid' : 'Unpaid balance');
    @endphp

    <style>
        .sale-hero {
            display: grid;
            gap: 18px;
        }
        .sale-hero-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }
        .sale-meta-line {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        .sale-summary-grid {
            display: grid;
            gap: 18px;
            grid-template-columns: 1.1fr 0.9fr;
        }
        .metric-card.primary {
            background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);
            border-color: #c7d6e2;
        }
        .metric-card.balance-card {
            border-left: 4px solid #d1a450;
        }
        .metric-label {
            color: var(--muted);
            font-size: 1rem;
            font-weight: 700;
        }
        .info-list {
            display: grid;
            gap: 12px;
        }
        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 10px 0;
            border-bottom: 1px solid var(--line);
        }
        .info-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }
        .section-card {
            display: grid;
            gap: 16px;
        }
        .table-caption {
            color: var(--muted);
            font-size: 0.94rem;
        }
        @media (max-width: 900px) {
            .sale-summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="hero sale-hero">
        <div class="sale-hero-top">
            <div>
                <p class="eyebrow">Invoice {{ $sale->invoice_no }}</p>
                <h1>Sale Details</h1>
                <div class="sale-meta-line">
                    <span class="meta-chip">{{ $sale->branch?->name ?? 'Main Shop' }}</span>
                    <span class="meta-chip">{{ $sale->customer?->name ?? 'Walk-in customer' }}</span>
                    <span class="status-pill {{ $paymentClass }}">{{ $paymentText }}</span>
                </div>
            </div>
            <div class="actions" style="margin-top: 0;">
                <a class="btn" href="{{ route('sales.receipt', $sale) }}" target="_blank" rel="noopener">Print Receipt</a>
            </div>
        </div>
    </div>

    <div class="sale-summary-grid">
        <div class="card metric-card primary">
            <p class="metric-label">Total Sale Value</p>
            <p class="metric">KES {{ number_format($sale->total_amount, 2) }}</p>
            <p class="muted">Full invoice amount recorded for this transaction.</p>
        </div>

        <div class="card">
            <div class="info-list">
                <div class="info-row">
                    <span class="metric-label">Paid</span>
                    <strong>KES {{ number_format($sale->paid_amount, 2) }}</strong>
                </div>
                <div class="info-row">
                    <span class="metric-label">Balance</span>
                    <strong>KES {{ number_format($sale->balance, 2) }}</strong>
                </div>
                <div class="info-row">
                    <span class="metric-label">Payment Method</span>
                    <strong>{{ strtoupper($sale->payment_method ?? 'N/A') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="grid">
        <div class="card metric-card">
            <p class="metric-label">Amount Paid</p>
            <p class="metric">KES {{ number_format($sale->paid_amount, 2) }}</p>
        </div>
        <div class="card metric-card balance-card">
            <p class="metric-label">Balance Due</p>
            <p class="metric">KES {{ number_format($sale->balance, 2) }}</p>
        </div>
    </div>

    @if ($sale->payment_method === 'mpesa' && $sale->mpesaIntent)
        <div class="card section-card" style="margin-top: 16px;">
            <div>
                <p class="eyebrow">Mobile Money</p>
                <h2>M-Pesa Payment</h2>
            </div>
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

    <div class="card section-card" style="margin-top: 16px;">
        <div>
            <h2>Items</h2>
            <p class="table-caption">Products, quantities, and selling prices captured on the invoice.</p>
        </div>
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

    <div class="card section-card" style="margin-top: 16px;">
        <div>
            <h2>Payments</h2>
            <p class="table-caption">Recorded collections and reference details linked to this sale.</p>
        </div>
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
