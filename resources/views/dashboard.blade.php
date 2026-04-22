@extends('layouts.app')

@section('content')
    <style>
        .dashboard-hero {
            display: grid;
            gap: 16px;
        }
        .dashboard-hero .summary-line {
            display: flex;
            gap: 12px 24px;
            flex-wrap: wrap;
            padding-top: 6px;
            border-top: 1px solid var(--line);
        }
        .dashboard-hero .summary-line span {
            color: var(--muted);
            font-weight: 700;
        }
        .dashboard-grid-classic {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .metric-card {
            display: grid;
            gap: 8px;
        }
        .metric-label {
            color: var(--muted);
            font-size: 1rem;
            font-weight: 700;
        }
        .metric-note {
            color: var(--muted);
            font-size: 0.9rem;
        }
        .table-card table td:last-child,
        .table-card table th:last-child {
            text-align: right;
        }
        @media (max-width: 900px) {
            .dashboard-grid-classic {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="hero dashboard-hero">
        <div>
            <p class="eyebrow">Daily Overview</p>
            <h1>Sales Dashboard</h1>
            <p class="muted">A straightforward view of today’s sales, cash received, credit issued, leading products, stock pressure, and customer balances.</p>
        </div>
        <div class="summary-line">
            <span>Shop: Talma Switch Traders</span>
            <span>Focus: Daily operations</span>
            <span>Updated from live sales records</span>
        </div>
    </div>

    <div class="dashboard-grid-classic">
        <div class="card metric-card">
            <p class="metric-label">Today's Sales</p>
            <p class="metric">KES {{ number_format($todaySales, 2) }}</p>
            <p class="metric-note">Total value of sales recorded today.</p>
        </div>
        <div class="card metric-card">
            <p class="metric-label">Cash Collected</p>
            <p class="metric">KES {{ number_format($todayCash, 2) }}</p>
            <p class="metric-note">Payments already received and posted.</p>
        </div>
        <div class="card metric-card">
            <p class="metric-label">Credit Issued</p>
            <p class="metric">KES {{ number_format($todayCredit, 2) }}</p>
            <p class="metric-note">Sales still outstanding from customers.</p>
        </div>
    </div>

    <div class="grid">
        <div class="card table-card">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Performance</p>
                    <h2>Top Products</h2>
                </div>
            </div>
            <table>
                <thead>
                <tr><th>Product</th><th>Qty</th></tr>
                </thead>
                <tbody>
                @forelse ($topProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->qty_sold }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">No sales yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="card table-card">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Attention Needed</p>
                    <h2>Low Stock</h2>
                </div>
            </div>
            <table>
                <thead>
                <tr><th>Product</th><th>Qty</th></tr>
                </thead>
                <tbody>
                @forelse ($lowStockItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->quantity }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">No low stock alerts.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card table-card">
        <div class="section-head">
            <div>
                <p class="eyebrow">Credit Watch</p>
                <h2>Outstanding Balances</h2>
            </div>
        </div>
        <table>
            <thead>
            <tr><th>Customer</th><th>Balance</th></tr>
            </thead>
            <tbody>
            @forelse ($customerBalances as $row)
                <tr>
                    <td>{{ $row->name }}</td>
                    <td>KES {{ number_format($row->balance, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="2">No outstanding balances.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
