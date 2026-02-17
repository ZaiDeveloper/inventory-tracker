<?php

namespace Database\Seeders;

use App\Enums\ProductTypeEnum;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'product_id' => 4450,
                'type' => ProductTypeEnum::SMARTPHONE->value,
                'brand' => 'Apple',
                'model' => 'iPhone SE',
                'capacity' => '2GB/16GB',
                'quantity' => 13,
            ],
            [
                'product_id' => 4768,
                'type' => ProductTypeEnum::SMARTPHONE->value,
                'brand' => 'Apple',
                'model' => 'iPhone SE',
                'capacity' => '2GB/32GB',
                'quantity' => 30,
            ],
            [
                'product_id' => 4451,
                'type' => ProductTypeEnum::SMARTPHONE->value,
                'brand' => 'Apple',
                'model' => 'iPhone SE',
                'capacity' => '2GB/64GB',
                'quantity' => 20,
            ],
            [
                'product_id' => 4574,
                'type' => ProductTypeEnum::SMARTPHONE->value,
                'brand' => 'Apple',
                'model' => 'iPhone SE',
                'capacity' => '2GB/128GB',
                'quantity' => 16,
            ],
            [
                'product_id' => 6039,
                'type' => ProductTypeEnum::SMARTPHONE->value,
                'brand' => 'Apple',
                'model' => 'iPhone SE (2020)',
                'capacity' => '3GB/64GB',
                'quantity' => 18,
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['id' => $productData['product_id']],
                [
                    'type' => $productData['type'],
                    'brand' => $productData['brand'],
                    'model' => $productData['model'],
                    'capacity' => $productData['capacity'],
                    'quantity' => $productData['quantity'],
                ]
            );
        }
    }
}
