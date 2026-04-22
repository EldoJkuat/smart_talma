<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todaySales = (float) Sale::query()->whereDate('created_at', today())->sum('total_amount');
        $todayCash = (float) Sale::query()->whereDate('created_at', today())->sum('paid_amount');
        $todayCredit = (float) Sale::query()->whereDate('created_at', today())->sum('balance');

        $topProducts = Product::query()
            ->select('products.name')
            ->join('sale_items', 'sale_items.product_id', '=', 'products.id')
            ->selectRaw('SUM(sale_items.quantity) as qty_sold')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('qty_sold')
            ->limit(5)
            ->get();

        $lowStockItems = Product::query()
            ->join('stocks', 'stocks.product_id', '=', 'products.id')
            ->whereColumn('stocks.quantity', '<=', 'products.reorder_level')
            ->select('products.name', 'stocks.quantity')
            ->orderBy('stocks.quantity')
            ->limit(8)
            ->get();

        $customerBalances = Customer::query()
            ->leftJoin('ledgers', 'ledgers.customer_id', '=', 'customers.id')
            ->select('customers.name')
            ->selectRaw("COALESCE(SUM(CASE WHEN ledgers.type = 'debit' THEN ledgers.amount ELSE -ledgers.amount END), 0) as balance")
            ->groupBy('customers.id', 'customers.name')
            ->having('balance', '>', 0)
            ->orderByDesc('balance')
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'todaySales',
            'todayCash',
            'todayCredit',
            'topProducts',
            'lowStockItems',
            'customerBalances'
        ));
    }
}
