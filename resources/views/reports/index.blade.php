@extends('layouts.app')

@section('content')
    <style>
        .reports-grid {
            display: grid;
            gap: 18px;
        }
        .reports-filter-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            align-items: end;
        }
        .report-kpis {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        }
        .report-card {
            display: grid;
            gap: 10px;
        }
        .report-card .metric {
            font-size: clamp(1.9rem, 3vw, 2.5rem);
        }
        .report-label {
            color: var(--muted);
            font-size: 0.98rem;
            font-weight: 700;
        }
        .report-section {
            display: grid;
            gap: 14px;
        }
        .report-table-note {
            color: var(--muted);
            font-size: 0.92rem;
        }
        .report-split {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .pill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .mini-stat {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #f4f7f9;
            border: 1px solid var(--line-strong);
            color: var(--muted);
            font-weight: 700;
        }
        @media (max-width: 900px) {
            .report-split {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="hero">
        <p class="eyebrow">Reporting</p>
        <h1>Business Reports</h1>
        <p class="muted">Review sales performance, collections, stock movement, top products, low stock, and customer balances over a chosen period.</p>
    </div>

    <div class="reports-grid">
        <form class="card" method="GET" action="{{ route('reports.index') }}">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Filters</p>
                    <h2>Report Range</h2>
                </div>
            </div>

            <div class="reports-filter-grid">
                <label>
                    Start Date
                    <input type="date" name="start_date" value="{{ $startDate }}">
                </label>
                <label>
                    End Date
                    <input type="date" name="end_date" value="{{ $endDate }}">
                </label>
                <label>
                    Branch
                    <select name="branch_id">
                        <option value="">All branches</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected((string) $branchId === (string) $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="actions" style="margin: 0;">
                    <button type="submit">Apply Filters</button>
                    <a class="btn-secondary" href="{{ route('reports.index') }}">Reset</a>
                </div>
            </div>
        </form>

        <div class="report-kpis">
            <div class="card report-card">
                <p class="report-label">Gross Sales</p>
                <p class="metric">KES {{ number_format($salesSummary['gross'], 2) }}</p>
                <p class="muted">Total invoice value for the selected period.</p>
            </div>
            <div class="card report-card">
                <p class="report-label">Collected</p>
                <p class="metric">KES {{ number_format($salesSummary['paid'], 2) }}</p>
                <p class="muted">Payments received against those sales.</p>
            </div>
            <div class="card report-card">
                <p class="report-label">Outstanding</p>
                <p class="metric">KES {{ number_format($salesSummary['balance'], 2) }}</p>
                <p class="muted">Open balances still due from customers.</p>
            </div>
            <div class="card report-card">
                <p class="report-label">Average Sale</p>
                <p class="metric">KES {{ number_format($salesSummary['average'], 2) }}</p>
                <p class="muted">{{ number_format($salesSummary['count']) }} sales recorded in this range.</p>
            </div>
        </div>

        <div class="card">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Operations Snapshot</p>
                    <h2>Stock And Cash Movement</h2>
                </div>
            </div>
            <div class="pill-list">
                <span class="mini-stat">Stock In: <strong>{{ number_format($stockMovementSummary['stock_in']) }}</strong></span>
                <span class="mini-stat">Stock Out: <strong>{{ number_format($stockMovementSummary['stock_out']) }}</strong></span>
                <span class="mini-stat">Sales Count: <strong>{{ number_format($salesSummary['count']) }}</strong></span>
            </div>
        </div>

        <div class="report-split">
            <div class="card report-section">
                <div>
                    <h2>Payment Breakdown</h2>
                    <p class="report-table-note">Collections grouped by payment method.</p>
                </div>
                <table>
                    <thead>
                    <tr><th>Method</th><th>Amount</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($paymentBreakdown as $payment)
                        <tr>
                            <td>{{ strtoupper($payment->payment_method) }}</td>
                            <td>KES {{ number_format($payment->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2">No payments recorded for this period.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card report-section">
                <div>
                    <h2>Low Stock</h2>
                    <p class="report-table-note">Products at or below reorder level.</p>
                </div>
                <table>
                    <thead>
                    <tr><th>Product</th><th>Qty</th><th>Reorder</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($lowStockItems as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ number_format($item->quantity) }}</td>
                            <td>{{ number_format($item->reorder_level) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No low stock items found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="report-split">
            <div class="card report-section">
                <div>
                    <h2>Top Products</h2>
                    <p class="report-table-note">Best-performing items by quantity sold.</p>
                </div>
                <table>
                    <thead>
                    <tr><th>Product</th><th>Qty Sold</th><th>Sales Value</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($topProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ number_format($product->qty_sold) }}</td>
                            <td>KES {{ number_format($product->sales_value, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No product sales found for this period.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card report-section">
                <div>
                    <h2>Outstanding Customer Balances</h2>
                    <p class="report-table-note">Customers with unpaid balances on ledger.</p>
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
                        <tr><td colspan="2">No outstanding balances found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card report-section">
            <div>
                <h2>Recent Sales</h2>
                <p class="report-table-note">Latest invoices within the selected range.</p>
            </div>
            <table>
                <thead>
                <tr><th>Invoice</th><th>Branch</th><th>Customer</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr>
                </thead>
                <tbody>
                @forelse ($recentSales as $sale)
                    <tr>
                        <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_no }}</a></td>
                        <td>{{ $sale->branch?->name ?? '-' }}</td>
                        <td>{{ $sale->customer?->name ?? 'Walk-in customer' }}</td>
                        <td>KES {{ number_format($sale->total_amount, 2) }}</td>
                        <td>KES {{ number_format($sale->paid_amount, 2) }}</td>
                        <td>KES {{ number_format($sale->balance, 2) }}</td>
                        <td>{{ ucfirst($sale->payment_status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">No sales found for this period.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
