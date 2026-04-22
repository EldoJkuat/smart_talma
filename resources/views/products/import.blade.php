@extends('layouts.app')

@section('content')
    <style>
        .import-shell {
            display: grid;
            gap: 18px;
            grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr);
            align-items: start;
        }
        .import-guide {
            position: sticky;
            top: 102px;
            display: grid;
            gap: 14px;
        }
        .guide-box {
            padding: 16px;
            border-radius: 18px;
            background: rgba(180, 83, 9, 0.08);
            color: #8a4607;
            line-height: 1.55;
        }
        @media (max-width: 960px) {
            .import-shell {
                grid-template-columns: 1fr;
            }
            .import-guide {
                position: static;
            }
        }
    </style>

    <div class="hero">
        <p class="eyebrow">Excel Import</p>
        <h1>Import Price List</h1>
        <p class="muted">Upload the Talma workbook and the system will create or update products, push quantities into the chosen branch, and store retail, wholesale, and technician prices.</p>
    </div>

    <div class="import-shell">
        <form class="card" method="POST" action="{{ route('products.import') }}" enctype="multipart/form-data">
            @csrf

            <div class="section-head">
                <div>
                    <p class="eyebrow">Import Settings</p>
                    <h2>Workbook Details</h2>
                </div>
            </div>

            <div class="form-grid">
                <label>
                    Branch To Stock
                    <select name="branch_id" required>
                        <option value="">Select branch</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Sheet Name
                    <input type="text" name="sheet_name" value="Talma" placeholder="Leave blank to use the first sheet">
                </label>
                <label>
                    Price List File
                    <input type="file" name="price_list" accept=".xlsx,.xls,.csv" required>
                </label>
            </div>

            <div class="card" style="margin-top: 18px; background: rgba(15, 118, 110, 0.04);">
                <h2>Expected Columns</h2>
                <p class="muted">The importer expects these headers in row 1: <strong>Item</strong>, <strong>QTY</strong>, <strong>Retail Price</strong>, <strong>Wholesale Price</strong>, <strong>Technician Price</strong>.</p>
            </div>

            <div class="actions">
                <button type="submit">Import Price List</button>
            </div>
        </form>

        <div class="import-guide">
            <div class="guide-box">
                <strong>Imported automatically</strong><br>
                Product name, quantity, default retail price, wholesale price, and technician price.
            </div>
            <div class="guide-box">
                <strong>Imported with care</strong><br>
                Blank quantity rows still update the product and prices, but do not add stock.
            </div>
            <div class="guide-box">
                <strong>Still needed later</strong><br>
                Buying price is not in this workbook, so profit reporting will still need that data separately.
            </div>
        </div>
    </div>
@endsection
