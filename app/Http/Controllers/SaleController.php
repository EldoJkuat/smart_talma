<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\Sales\SaleService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class SaleController extends Controller
{
    public function __construct(private readonly SaleService $saleService)
    {
    }

    public function index(): View
    {
        $sales = Sale::query()->with(['customer', 'branch'])->latest()->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();
        $customers = Customer::query()->orderBy('name')->get();
        $products = Product::query()->with('stocks')->where('is_active', true)->orderBy('name')->get();

        return view('sales.create', compact('branches', 'customers', 'products'));
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        try {
            $sale = $this->saleService->create($request->validated(), auth()->id());
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors([
                'sale' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('sales.show', $sale)->with('status', 'Sale completed successfully.');
    }

    public function show(Sale $sale): View
    {
        $sale->load(['items.product', 'payments', 'customer', 'branch', 'mpesaIntent']);

        return view('sales.show', compact('sale'));
    }

    public function receipt(Sale $sale): View
    {
        $sale->load(['items.product', 'payments', 'customer', 'branch']);

        return view('sales.receipt', compact('sale'));
    }
}
