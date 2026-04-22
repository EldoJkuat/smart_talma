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
            border-radius: 18px;
            background: rgba(15, 118, 110, 0.06);
            border: 1px solid rgba(15, 118, 110, 0.08);
        }
        .guide-step strong {
            display: block;
            margin-bottom: 6px;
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
        <p class="eyebrow">Inventory Setup</p>
        <h1>Add Product</h1>
        <p class="muted">Create the product once, set the default retail price, and optionally load opening stock into the branch receiving the first quantity.</p>
    </div>

    <div class="product-form-shell">
        <form class="card" method="POST" action="{{ route('products.store') }}">
            @csrf

            <div class="section-head">
                <div>
                    <p class="eyebrow">Product Master</p>
                    <h2>Core Details</h2>
                </div>
            </div>

            <div class="form-grid">
                <label>
                    Product Name
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </label>
                <label>
                    SKU
                    <input type="text" name="sku" value="{{ old('sku') }}" required>
                </label>
                <label>
                    Category
                    <select name="category_id">
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Buying Price
                    <input type="number" step="0.01" name="buying_price" value="{{ old('buying_price') }}" required>
                </label>
                <label>
                    Retail Selling Price
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price') }}" required>
                </label>
                <label>
                    Wholesale Price
                    <input type="number" step="0.01" name="wholesale_price" value="{{ old('wholesale_price') }}">
                </label>
                <label>
                    Technician Price
                    <input type="number" step="0.01" name="technician_price" value="{{ old('technician_price') }}">
                </label>
                <label>
                    Reorder Level
                    <input type="number" name="reorder_level" value="{{ old('reorder_level', 0) }}" required>
                </label>
            </div>

            <label>
                Description
                <textarea name="description" rows="4">{{ old('description') }}</textarea>
            </label>

            <label style="display: flex; align-items: center; gap: 10px; font-weight: 700;">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1') == '1')" style="width: auto; margin: 0;">
                Keep this product active for sales
            </label>

            <div class="section-head" style="margin-top: 18px;">
                <div>
                    <p class="eyebrow">Opening Stock</p>
                    <h2>Initial Quantity</h2>
                </div>
            </div>

            <div class="form-grid">
                <label>
                    Branch
                    <select name="branch_id">
                        <option value="">Select branch</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Opening Stock
                    <input type="number" name="opening_stock" value="{{ old('opening_stock', 0) }}" min="0">
                </label>
            </div>

            <label>
                Stock Notes
                <input type="text" name="stock_notes" value="{{ old('stock_notes') }}" placeholder="Opening stock, supplier delivery, first count">
            </label>

            <div class="actions">
                <button type="submit">Save Product</button>
            </div>
        </form>

        <div class="guide-card">
            <div class="guide-step">
                <strong>1. Create the item</strong>
                <span class="muted">Name, SKU, category, and prices build the product master record.</span>
            </div>
            <div class="guide-step">
                <strong>2. Load first stock</strong>
                <span class="muted">Opening stock is optional, but helpful so the product can be sold immediately.</span>
            </div>
            <div class="guide-step">
                <strong>3. Restock later</strong>
                <span class="muted">After saving, you can add more stock any time from the products inventory board.</span>
            </div>
        </div>
    </div>
@endsection
