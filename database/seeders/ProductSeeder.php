<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Beras', 'unit' => 'kg', 'buy_price' => 12500, 'sell_price' => 14000, 'stock' => 25, 'min_stock' => 5],
            ['name' => 'Minyak', 'unit' => 'liter', 'buy_price' => 15500, 'sell_price' => 17000, 'stock' => 20, 'min_stock' => 5],
            ['name' => 'Gula', 'unit' => 'kg', 'buy_price' => 16500, 'sell_price' => 18000, 'stock' => 15, 'min_stock' => 4],
            ['name' => 'Gas', 'unit' => 'tabung', 'buy_price' => 18000, 'sell_price' => 22000, 'stock' => 10, 'min_stock' => 3],
            ['name' => 'Telur', 'unit' => 'butir', 'buy_price' => 1800, 'sell_price' => 2200, 'stock' => 60, 'min_stock' => 15],
            ['name' => 'Es Batu', 'unit' => 'bungkus', 'buy_price' => 1000, 'sell_price' => 2000, 'stock' => 30, 'min_stock' => 10],
        ];

        foreach ($products as $item) {
            Product::create($item);
        }
    }
}