@extends('layouts.app')

@section('content')
    @php
        $totalProducts = $products->count();
        $totalUnits = $products->sum(fn ($product) => $product->stocks->sum('quantity'));
        $lowStockCount = $products->filter(fn ($product) => $product->stocks->sum('quantity') <= $product->reorder_level)->count();
        $outOfStockCount = $products->filter(fn ($product) => $product->stocks->sum('quantity') === 0)->count();
    @endphp

    <style>
        .inventory-board {
            display: grid;
            gap: 18px;
        }
        .inventory-kpis {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }
        .inventory-kpis .card {
            padding: 18px 20px;
        }
        .inventory-kpis .metric {
            font-size: 2.2rem;
        }
        .inventory-table-shell {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 24px;
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }
        .table-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 18px 20px;
            border-bottom: 1px solid rgba(18, 32, 47, 0.08);
            background: rgba(248, 251, 252, 0.94);
        }
        .table-toolbar p {
            max-width: 56ch;
        }
        .table-wrap {
            overflow: auto;
        }
        .inventory-table {
            width: 100%;
            min-width: 920px;
            border-collapse: collapse;
            background: transparent;
        }
        .inventory-table th,
        .inventory-table td {
            padding: 12px 14px;
            border-bottom: 1px solid rgba(18, 32, 47, 0.08);
            vertical-align: top;
            text-align: left;
        }
        .inventory-table th {
            background: rgba(15, 118, 110, 0.04);
            color: var(--muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 800;
            white-space: nowrap;
        }
        .product-main {
            display: grid;
            gap: 6px;
        }
        .product-name {
            font-weight: 800;
            font-size: 1rem;
            color: var(--ink);
        }
        .sku-line {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .sku-chip,
        .status-chip,
        .price-chip {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 800;
            line-height: 1;
        }
        .sku-chip {
            background: rgba(18, 32, 47, 0.06);
            color: var(--muted);
        }
        .status-chip {
            background: rgba(15, 118, 110, 0.08);
            color: var(--brand);
        }
        .status-chip.warn {
            background: rgba(180, 83, 9, 0.12);
            color: var(--accent);
        }
        .status-chip.danger {
            background: rgba(185, 28, 28, 0.1);
            color: var(--danger);
        }
        .stock-mini,
        .meta-mini {
            display: grid;
            gap: 7px;
        }
        .stock-mini div,
        .meta-mini div {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 7px 9px;
            border-radius: 12px;
            background: rgba(18, 32, 47, 0.04);
        }
        .stock-mini strong,
        .meta-mini strong {
            white-space: nowrap;
        }
        .restock-inline {
            display: grid;
            gap: 7px;
            min-width: 200px;
        }
        .restock-inline button {
            width: 100%;
        }
        .muted-small {
            color: var(--muted);
            font-size: 0.88rem;
        }
        .product-meta {
            display: flex;
            align-items: center;
            gap: 8px 10px;
            flex-wrap: wrap;
        }
        .inline-note {
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 700;
        }
        .stock-total {
            display: grid;
            gap: 8px;
        }
        .stock-total strong {
            font-size: 1.15rem;
        }
        .empty-state {
            text-align: center;
            padding: 28px;
        }
        @media (max-width: 760px) {
            .table-toolbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="inventory-board">
        <div class="hero">
            <p class="eyebrow">Inventory Workspace</p>
            <h1>Products</h1>
            <p class="muted">A compact stock and pricing view for scanning many items quickly, while still letting you restock from the same screen.</p>
            <div class="actions">
                <a class="btn" href="{{ route('products.create') }}">Add Product</a>
                <a class="btn-secondary" href="{{ route('products.import.form') }}">Import Price List</a>
            </div>
        </div>

        <div class="inventory-kpis">
            <div class="card">
                <p class="muted">Products</p>
                <p class="metric">{{ $totalProducts }}</p>
            </div>
            <div class="card">
                <p class="muted">Units In Stock</p>
                <p class="metric">{{ number_format($totalUnits) }}</p>
            </div>
            <div class="card">
                <p class="muted">Low Stock</p>
                <p class="metric">{{ $lowStockCount }}</p>
            </div>
            <div class="card">
                <p class="muted">Out Of Stock</p>
                <p class="metric">{{ $outOfStockCount }}</p>
            </div>
        </div>

        <div class="inventory-table-shell">
            <div class="table-toolbar">
                <div>
                    <h2>Inventory Table</h2>
                    <p class="muted">Stock, price levels, and quick restock controls are kept visible without letting one product take over the page.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table class="inventory-table">
                    <thead>
                    <tr>
                        <th style="width: 33%;">Product</th>
                        <th style="width: 20%;">Pricing</th>
                        <th style="width: 27%;">Stock</th>
                        <th style="width: 20%;">Quick Restock</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($products as $product)
                        @php
                            $stockTotal = $product->stocks->sum('quantity');
                            $statusClass = $stockTotal === 0 ? 'danger' : ($stockTotal <= $product->reorder_level ? 'warn' : '');
                            $statusText = $stockTotal === 0 ? 'Out of stock' : ($stockTotal <= $product->reorder_level ? 'Low stock' : 'Healthy');
                        @endphp
                        <tr>
                            <td>
                                <div class="product-main">
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="product-meta">
                                        <span class="sku-chip">{{ $product->sku }}</span>
                                        <span class="inline-note">{{ $product->category?->name ?? 'Uncategorized' }}</span>
                                        <span class="status-chip {{ $statusClass }}">{{ $statusText }}</span>
                                    </div>
                                    @if ($product->description)
                                        <div class="muted-small">{{ $product->description }}</div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="meta-mini">
                                    <div>
                                        <span>Retail</span>
                                        <strong>KES {{ number_format($product->selling_price, 2) }}</strong>
                                    </div>
                                    <div>
                                        <span>Buying</span>
                                        <strong>KES {{ number_format($product->buying_price, 2) }}</strong>
                                    </div>
                                    <div>
                                        <span>Reorder at</span>
                                        <strong>{{ number_format($product->reorder_level) }}</strong>
                                    </div>
                                    @foreach ($product->prices as $price)
                                        <div>
                                            <span>{{ ucfirst($price->price_type) }}</span>
                                            <strong>KES {{ number_format($price->amount, 2) }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="stock-total">
                                    <div>
                                        <strong>{{ number_format($stockTotal) }}</strong>
                                        <span class="inline-note">units on hand</span>
                                    </div>
                                </div>
                                <div class="stock-mini" style="margin-top: 8px;">
                                    @forelse ($product->stocks as $stock)
                                        <div>
                                            <span>{{ $stock->branch?->name }}</span>
                                            <strong>{{ $stock->quantity }}</strong>
                                        </div>
                                    @empty
                                        <span class="muted-small">No stock yet</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                <form class="restock-inline" method="POST" action="{{ route('products.restock', $product) }}">
                                    @csrf
                                    <a class="btn-secondary" href="{{ route('products.edit', $product) }}" style="text-align: center;">Edit Details</a>
                                    <select name="branch_id" required>
                                        <option value="">Branch</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="quantity" min="1" placeholder="Qty" required>
                                    <input type="text" name="notes" placeholder="Note">
                                    <button type="submit" class="btn-secondary">Add Stock</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <h2>No products yet</h2>
                                <p class="muted">Start by adding a product manually or import your existing Excel price list.</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
