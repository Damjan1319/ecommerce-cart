<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Seeder za kreiranje test proizvoda
 * 
 * Kreira različite proizvode sa različitim cenama i količinama na stanju
 * za testiranje funkcionalnosti e-commerce sistema.
 */
class ProductSeeder extends Seeder
{
    /**
     * Pokreće seeder.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'price' => 1299.99,
                'stock_quantity' => 15,
                'description' => 'Premium laptop sa Intel i7 procesorom i 16GB RAM-a.',
            ],
            [
                'name' => 'iPhone 15 Pro',
                'price' => 1099.99,
                'stock_quantity' => 8,
                'description' => 'Najnoviji iPhone sa naprednim kamerama i A17 Pro čipom.',
            ],
            [
                'name' => 'Samsung 55" Smart TV',
                'price' => 799.99,
                'stock_quantity' => 3, // Nisko stanje za testiranje obaveštenja
                'description' => '4K UHD Smart TV sa HDR tehnologijom.',
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'price' => 399.99,
                'stock_quantity' => 12,
                'description' => 'Premium noise-cancelling slušalice sa odličnom zvučnom izolacijom.',
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'price' => 349.99,
                'stock_quantity' => 5, // Nisko stanje za testiranje obaveštenja
                'description' => 'Portable gaming konzola sa OLED ekranom.',
            ],
            [
                'name' => 'Canon EOS R6 Mark II',
                'price' => 2499.99,
                'stock_quantity' => 4, // Nisko stanje za testiranje obaveštenja
                'description' => 'Profesionalna mirrorless kamera sa 24.2MP senzorom.',
            ],
            [
                'name' => 'Apple MacBook Pro 16"',
                'price' => 2499.99,
                'stock_quantity' => 10,
                'description' => 'Profesionalni laptop sa M3 Pro čipom i 18GB RAM-a.',
            ],
            [
                'name' => 'Sony PlayStation 5',
                'price' => 499.99,
                'stock_quantity' => 20,
                'description' => 'Najnovija generacija gaming konzole sa SSD storage-om.',
            ],
            [
                'name' => 'Dyson V15 Detect Vacuum',
                'price' => 749.99,
                'stock_quantity' => 6,
                'description' => 'Bežični usisivač sa laser tehnologijom za detekciju prašine.',
            ],
            [
                'name' => 'Bose QuietComfort Earbuds',
                'price' => 279.99,
                'stock_quantity' => 14,
                'description' => 'True wireless slušalice sa aktivnim uklanjanjem buke.',
            ],
        ];

        // Kreiranje proizvoda
        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Uspešno kreirano ' . count($products) . ' proizvoda.');
    }
}
