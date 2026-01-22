<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Seeder for creating test products
 * 
 * Creates various products with different prices and stock quantities
 * for testing e-commerce system functionality.
 */
class ProductSeeder extends Seeder
{
    /**
     * Run the seeder.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'price' => 1299.99,
                'stock_quantity' => 15,
                'description' => 'Premium laptop with Intel i7 processor and 16GB RAM.',
            ],
            [
                'name' => 'iPhone 15 Pro',
                'price' => 1099.99,
                'stock_quantity' => 8,
                'description' => 'Latest iPhone with advanced cameras and A17 Pro chip.',
            ],
            [
                'name' => 'Samsung 55" Smart TV',
                'price' => 799.99,
                'stock_quantity' => 3, // Low stock for testing notifications
                'description' => '4K UHD Smart TV with HDR technology.',
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'price' => 399.99,
                'stock_quantity' => 12,
                'description' => 'Premium noise-cancelling headphones with excellent sound isolation.',
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'price' => 349.99,
                'stock_quantity' => 5, // Low stock for testing notifications
                'description' => 'Portable gaming console with OLED screen.',
            ],
            [
                'name' => 'Canon EOS R6 Mark II',
                'price' => 2499.99,
                'stock_quantity' => 4, // Low stock for testing notifications
                'description' => 'Professional mirrorless camera with 24.2MP sensor.',
            ],
            [
                'name' => 'Apple MacBook Pro 16"',
                'price' => 2499.99,
                'stock_quantity' => 10,
                'description' => 'Professional laptop with M3 Pro chip and 18GB RAM.',
            ],
            [
                'name' => 'Sony PlayStation 5',
                'price' => 499.99,
                'stock_quantity' => 20,
                'description' => 'Latest generation gaming console with SSD storage.',
            ],
            [
                'name' => 'Dyson V15 Detect Vacuum',
                'price' => 749.99,
                'stock_quantity' => 6,
                'description' => 'Cordless vacuum with laser technology for dust detection.',
            ],
            [
                'name' => 'Bose QuietComfort Earbuds',
                'price' => 279.99,
                'stock_quantity' => 14,
                'description' => 'True wireless earbuds with active noise cancellation.',
            ],
        ];

        // Create products
        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Successfully created ' . count($products) . ' products.');
    }
}
