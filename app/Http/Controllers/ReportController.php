<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->string('start_date')->toString() ?: now()->startOfMonth()->toDateString();
        $endDate = $request->string('end_date')->toString() ?: now()->toDateString();
        $branchId = $request->integer('branch_id') ?: null;

        $salesQuery = Sale::query()
            ->with(['branch', 'customer'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        $paymentsQuery = Payment::query()
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        $stockMovementQuery = StockMovement::query()
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($branchId) {
            $salesQuery->where('branch_id', $branchId);
            $paymentsQuery->whereHas('sale', fn ($query) => $query->where('branch_id', $branchId));
            $stockMovementQuery->where('branch_id', $branchId);
        }

        $salesSummary = [
            'count' => (clone $salesQuery)->count(),
            'gross' => (float) (clone $salesQuery)->sum('total_amount'),
            'paid' => (float) (clone $salesQuery)->sum('paid_amount'),
            'balance' => (float) (clone $salesQuery)->sum('balance'),
        ];

        $salesSummary['average'] = $salesSummary['count'] > 0
            ? $salesSummary['gross'] / $salesSummary['count']
            : 0;

        $paymentBreakdown = (clone $paymentsQuery)
            ->selectRaw('payment_method, SUM(amount) as total_amount')
            ->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();

        $topProducts = Product::query()
            ->select('products.id', 'products.name')
            ->join('sale_items', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->when($branchId, fn ($query) => $query->where('sales.branch_id', $branchId))
            ->whereBetween('sales.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->selectRaw('SUM(sale_items.quantity) as qty_sold')
            ->selectRaw('SUM(sale_items.total) as sales_value')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('qty_sold')
            ->limit(10)
            ->get();

        $recentSales = (clone $salesQuery)
            ->latest()
            ->limit(12)
            ->get();

        $lowStockItems = Product::query()
            ->join('stocks', 'stocks.product_id', '=', 'products.id')
            ->when($branchId, fn ($query) => $query->where('stocks.branch_id', $branchId))
            ->whereColumn('stocks.quantity', '<=', 'products.reorder_level')
            ->select('products.name', 'products.reorder_level', 'stocks.quantity')
            ->orderBy('stocks.quantity')
            ->limit(12)
            ->get();

        $stockMovementSummary = [
            'stock_in' => (int) (clone $stockMovementQuery)->where('type', 'in')->sum('quantity'),
            'stock_out' => (int) (clone $stockMovementQuery)->where('type', 'out')->sum('quantity'),
        ];

        $customerBalances = Customer::query()
            ->leftJoin('ledgers', 'ledgers.customer_id', '=', 'customers.id')
            ->select('customers.name')
            ->selectRaw("COALESCE(SUM(CASE WHEN ledgers.type = 'debit' THEN ledgers.amount ELSE -ledgers.amount END), 0) as balance")
            ->groupBy('customers.id', 'customers.name')
            ->having('balance', '>', 0)
            ->orderByDesc('balance')
            ->limit(12)
            ->get();

        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'branchId',
            'branches',
            'salesSummary',
            'paymentBreakdown',
            'topProducts',
            'recentSales',
            'lowStockItems',
            'stockMovementSummary',
            'customerBalances'
        ));
    }
}
