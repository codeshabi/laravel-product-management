<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Pro 15"',
                'description' => 'High-performance laptop for professionals',
                'price' => 1999.99,
                'stock' => 25,
                'category' => 'Electronics',
                'is_active' => true
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with long battery life',
                'price' => 29.99,
                'stock' => 150,
                'category' => 'Electronics',
                'is_active' => true
            ],
            [
                'name' => 'Office Chair',
                'description' => 'Comfortable ergonomic office chair',
                'price' => 299.99,
                'stock' => 45,
                'category' => 'Furniture',
                'is_active' => true
            ],
            [
                'name' => 'Coffee Mug',
                'description' => 'Ceramic coffee mug with company logo',
                'price' => 12.99,
                'stock' => 200,
                'category' => 'Office Supplies',
                'is_active' => true
            ],
            [
                'name' => 'Standing Desk',
                'description' => 'Adjustable height standing desk',
                'price' => 599.99,
                'stock' => 12,
                'category' => 'Furniture',
                'is_active' => false
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}