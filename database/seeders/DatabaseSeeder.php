<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@talma.test'],
            [
                'name' => 'Talma Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $mainBranch = Branch::query()->updateOrCreate(
            ['code' => 'MAIN'],
            [
                'name' => 'Main Shop',
                'phone' => '0700000000',
                'location' => 'Talma Switch Traders',
                'is_active' => true,
            ]
        );

        $switches = Category::query()->updateOrCreate(['name' => 'Switches'], ['description' => null]);
        $cables = Category::query()->updateOrCreate(['name' => 'Cables'], ['description' => null]);

        $products = [
            [
                'name' => 'Double Pole Switch',
                'sku' => 'SW-001',
                'category_id' => $switches->id,
                'buying_price' => 250,
                'selling_price' => 350,
                'reorder_level' => 10,
            ],
            [
                'name' => '1.5mm Cable Roll',
                'sku' => 'CB-001',
                'category_id' => $cables->id,
                'buying_price' => 4200,
                'selling_price' => 5000,
                'reorder_level' => 5,
            ],
        ];

        foreach ($products as $attributes) {
            $product = Product::query()->updateOrCreate(
                ['sku' => $attributes['sku']],
                $attributes + ['is_active' => true]
            );

            Stock::query()->updateOrCreate([
                'product_id' => $product->id,
                'branch_id' => $mainBranch->id,
            ], [
                'quantity' => 50,
            ]);
        }

        Customer::query()->updateOrCreate(
            ['name' => 'Walk-in Cash Customer'],
            [
                'phone' => null,
                'credit_limit' => 0,
                'opening_balance' => 0,
            ]
        );
    }
}
