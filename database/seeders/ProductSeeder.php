<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $products = [
            [
                'sku' => 'SKU-1001',
                'name' => 'A4 Paper',
                'unit' => 'Pack',
                'current_stock' => 150,
            ],
            [
                'sku' => 'SKU-1002',
                'name' => 'Ball Pen',
                'unit' => 'Piece',
                'current_stock' => 500,
            ],
            [
                'sku' => 'SKU-1003',
                'name' => 'Notebook',
                'unit' => 'Piece',
                'current_stock' => 200,
            ],
            [
                'sku' => 'SKU-1004',
                'name' => 'Stapler',
                'unit' => 'Piece',
                'current_stock' => 40,
            ],
            [
                'sku' => 'SKU-1005',
                'name' => 'Printer Ink',
                'unit' => 'Bottle',
                'current_stock' => 30,
            ],
            [
                'sku' => 'SKU-1006',
                'name' => 'Mouse',
                'unit' => 'Piece',
                'current_stock' => 60,
            ],
            [
                'sku' => 'SKU-1007',
                'name' => 'Keyboard',
                'unit' => 'Piece',
                'current_stock' => 45,
            ],
            [
                'sku' => 'SKU-1008',
                'name' => 'USB Flash Drive',
                'unit' => 'Piece',
                'current_stock' => 80,
            ],
            [
                'sku' => 'SKU-1009',
                'name' => 'Office Chair',
                'unit' => 'Piece',
                'current_stock' => 15,
            ],
            [
                'sku' => 'SKU-1010',
                'name' => 'Desk Lamp',
                'unit' => 'Piece',
                'current_stock' => 25,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
