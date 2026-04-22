<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportPriceListRequest;
use App\Http\Requests\StockAdjustmentRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Services\Inventory\PriceListImportService;
use App\Services\Inventory\StockService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
        private readonly PriceListImportService $priceListImportService,
    )
    {
    }

    public function index(): View
    {
        $products = Product::query()->with(['category', 'stocks.branch', 'prices'])->latest()->get();
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();

        return view('products.index', compact('products', 'branches'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();

        return view('products.create', compact('categories', 'branches'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $product = Product::query()->create([
            'name' => $data['name'],
            'sku' => $data['sku'],
            'category_id' => $data['category_id'] ?? null,
            'buying_price' => $data['buying_price'],
            'selling_price' => $data['selling_price'],
            'reorder_level' => $data['reorder_level'],
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        $this->syncPriceTiers($product, $data);

        if (($data['opening_stock'] ?? 0) > 0 && ! empty($data['branch_id'])) {
            $this->stockService->addStock(
                $product,
                (int) $data['branch_id'],
                (int) $data['opening_stock'],
                $data['stock_notes'] ?? 'Opening stock'
            );
        }

        return redirect()->route('products.index')->with('status', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load(['stocks.branch', 'prices']);
        $categories = Category::query()->orderBy('name')->get();
        $priceMap = $product->prices->pluck('amount', 'price_type');

        return view('products.edit', compact('product', 'categories', 'priceMap'));
    }

    public function update(Product $product, StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $product->update([
            'name' => $data['name'],
            'sku' => $data['sku'],
            'category_id' => $data['category_id'] ?? null,
            'buying_price' => $data['buying_price'],
            'selling_price' => $data['selling_price'],
            'reorder_level' => $data['reorder_level'],
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        $this->syncPriceTiers($product, $data);

        return redirect()->route('products.index')->with('status', 'Product updated successfully.');
    }

    public function restock(Product $product, StockAdjustmentRequest $request): RedirectResponse
    {
        $this->stockService->addStock(
            $product,
            (int) $request->validated('branch_id'),
            (int) $request->validated('quantity'),
            $request->validated('notes') ?: 'Restocked'
        );

        return redirect()->route('products.index')->with('status', 'Stock added successfully.');
    }

    public function importForm(): View
    {
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();

        return view('products.import', compact('branches'));
    }

    public function import(ImportPriceListRequest $request): RedirectResponse
    {
        $result = $this->priceListImportService->import(
            $request->file('price_list'),
            (int) $request->validated('branch_id'),
            $request->validated('sheet_name')
        );

        return redirect()->route('products.index')->with(
            'status',
            "Import complete. Created {$result['created']} products, updated {$result['updated']}, added stock to {$result['restocked']} rows, skipped {$result['skipped']} blank rows."
        );
    }

    private function syncPriceTiers(Product $product, array $data): void
    {
        foreach (['wholesale', 'technician'] as $priceType) {
            $field = "{$priceType}_price";
            $amount = $data[$field] ?? null;

            if ($amount === null || $amount === '') {
                ProductPrice::query()
                    ->where('product_id', $product->id)
                    ->where('price_type', $priceType)
                    ->delete();

                continue;
            }

            ProductPrice::query()->updateOrCreate(
                [
                    'product_id' => $product->id,
                    'price_type' => $priceType,
                ],
                [
                    'amount' => $amount,
                ]
            );
        }
    }
}
