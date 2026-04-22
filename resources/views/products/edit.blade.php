@extends('layouts.app')

@section('content')
    <style>
        .product-form-shell {
            display: grid;
            gap: 18px;
            grid-template-columns: minmax(0, 1.2fr) minmax(280px, 0.8fr);
            align-items: start;
        }
        .guide-card {
            position: sticky;
            top: 102px;
            display: grid;
            gap: 14px;
        }
        .guide-step {
            padding: 16px;
            border-radius: 14px;
            background: var(--brand-soft);
            border: 1px solid #dbe4eb;
        }
        .guide-step strong {
            display: block;
            margin-bottom: 6px;
        }
        .stock-summary {
            display: grid;
            gap: 10px;
        }
        .stock-summary div {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #f8fafb;
            border: 1px solid var(--line);
        }
        @media (max-width: 960px) {
            .product-form-shell {
                grid-template-columns: 1fr;
            }
            .guide-card {
                position: static;
            }
        }
    </style>

    <div class="hero">
        <p class="eyebrow">Inventory Maintenance</p>
        <h1>Edit Product</h1>
        <p class="muted">Update pricing, reorder settings, product identity, and selling status without affecting current stock records.</p>
    </div>

    <div class="product-form-shell">
        <form class="card" method="POST" action="{{ route('products.update', $product) }}">
            @csrf
            @method('PUT')

            <div class="section-head">
                <div>
                    <p class="eyebrow">Product Master</p>
                    <h2>Core Details</h2>
                </div>
            </div>

            <div class="form-grid">
                <label>
                    Product Name
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
                </label>
                <label>
                    SKU
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required>
                </label>
                <label>
                    Category
                    <select name="category_id">
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Buying Price
                    <input type="number" step="0.01" name="buying_price" value="{{ old('buying_price', $product->buying_price) }}" required>
                </label>
                <label>
                    Retail Selling Price
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required>
                </label>
                <label>
                    Wholesale Price
                    <input type="number" step="0.01" name="wholesale_price" value="{{ old('wholesale_price', $priceMap['wholesale'] ?? '') }}">
                </label>
                <label>
                    Technician Price
                    <input type="number" step="0.01" name="technician_price" value="{{ old('technician_price', $priceMap['technician'] ?? '') }}">
                </label>
                <label>
                    Reorder Level
                    <input type="number" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level) }}" required>
                </label>
            </div>

            <label>
                Description
                <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>
            </label>

            <label style="display: flex; align-items: center; gap: 10px; font-weight: 700;">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active) == 1) style="width: auto; margin: 0;">
                Keep this product active for sales
            </label>

            <div class="actions">
                <button type="submit">Save Changes</button>
                <a class="btn-secondary" href="{{ route('products.index') }}">Back to Products</a>
            </div>
        </form>

        <div class="guide-card">
            <div class="guide-step">
                <strong>Current stock</strong>
                <div class="stock-summary">
                    <div>
                        <span>Total on hand</span>
                        <strong>{{ number_format($product->stocks->sum('quantity')) }}</strong>
                    </div>
                    @forelse ($product->stocks as $stock)
                        <div>
                            <span>{{ $stock->branch?->name ?? 'Branch' }}</span>
                            <strong>{{ number_format($stock->quantity) }}</strong>
                        </div>
                    @empty
                        <div>
                            <span>No stock loaded yet</span>
                            <strong>0</strong>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="guide-step">
                <strong>What you can update here</strong>
                <span class="muted">Names, SKU, category, retail price, wholesale price, technician price, reorder level, description, and active status.</span>
            </div>
            <div class="guide-step">
                <strong>What stays separate</strong>
                <span class="muted">Stock quantities still move through restocking and sales, so inventory history remains clean.</span>
            </div>
        </div>
    </div>
@endsection
