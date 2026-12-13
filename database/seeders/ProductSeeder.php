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
                'name' => 'Laptop',
                'price' => 55000,
                'quantity' => 10,
            ],
            [
                'name' => 'Mobile Phone',
                'price' => 25000,
                'quantity' => 15,
            ],
            [
                'name' => 'Keyboard',
                'price' => 1200,
                'quantity' => 30,
            ],
            [
                'name' => 'Mouse',
                'price' => 600,
                'quantity' => 40,
            ],
            [
                'name' => 'Monitor',
                'price' => 12000,
                'quantity' => 12,
            ],
            [
                'name' => 'Headphones',
                'price' => 1800,
                'quantity' => 20,
            ],
            [
                'name' => 'Printer',
                'price' => 8500,
                'quantity' => 8,
            ],
            [
                'name' => 'USB Drive',
                'price' => 500,
                'quantity' => 50,
            ],
            [
                'name' => 'Webcam',
                'price' => 2200,
                'quantity' => 18,
            ],
            [
                'name' => 'Speaker',
                'price' => 3000,
                'quantity' => 14,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
