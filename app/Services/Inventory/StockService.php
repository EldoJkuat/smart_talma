<?php

namespace App\Services\Inventory;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function addStock(Product $product, int $branchId, int $quantity, ?string $notes = null): Stock
    {
        return DB::transaction(function () use ($product, $branchId, $quantity, $notes) {
            $stock = Stock::query()->firstOrCreate(
                [
                    'product_id' => $product->id,
                    'branch_id' => $branchId,
                ],
                [
                    'quantity' => 0,
                ]
            );

            $stock->increment('quantity', $quantity);
            $stock->refresh();

            StockMovement::query()->create([
                'stock_id' => $stock->id,
                'product_id' => $product->id,
                'branch_id' => $branchId,
                'type' => 'in',
                'quantity' => $quantity,
                'reference_type' => Product::class,
                'reference_id' => $product->id,
                'notes' => $notes ?: 'Stock added',
            ]);

            return $stock;
        });
    }
}
