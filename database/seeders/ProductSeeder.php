<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $laptops = [
            [
                'title' => 'ASUS ROG Strix G15 Gaming Laptop',
                'description' => 'Powerful gaming laptop with AMD Ryzen 9 processor, NVIDIA RTX 4060 graphics, 16GB RAM, and 512GB SSD. Perfect for gaming enthusiasts and content creators.',
                'price' => 89999.00,
                'brand' => 'ASUS',
                'processor' => 'AMD Ryzen 9 7940HS',
                'ram' => '16GB DDR5',
                'storage' => '512GB NVMe SSD',
                'type' => 'Gaming',
                'is_available' => true,
            ],
            [
                'title' => 'MacBook Pro 14-inch M3',
                'description' => 'Apple\'s latest MacBook Pro with M3 chip, 18GB unified memory, and 512GB SSD. Ideal for professionals and creative work.',
                'price' => 129999.00,
                'brand' => 'Apple',
                'processor' => 'Apple M3',
                'ram' => '18GB Unified Memory',
                'storage' => '512GB SSD',
                'type' => 'Business',
                'is_available' => true,
            ],
            [
                'title' => 'Dell XPS 13 Plus Ultrabook',
                'description' => 'Sleek ultrabook with Intel Core i7, 16GB RAM, and 1TB SSD. Premium design for professionals on the go.',
                'price' => 94999.00,
                'brand' => 'Dell',
                'processor' => 'Intel Core i7-1360P',
                'ram' => '16GB LPDDR5',
                'storage' => '1TB NVMe SSD',
                'type' => 'Ultrabook',
                'is_available' => true,
            ],
            [
                'title' => 'HP Pavilion 15.6" Laptop',
                'description' => 'Affordable laptop with Intel Core i5, 8GB RAM, and 256GB SSD. Great for everyday computing tasks.',
                'price' => 34999.00,
                'brand' => 'HP',
                'processor' => 'Intel Core i5-1235U',
                'ram' => '8GB DDR4',
                'storage' => '256GB SSD',
                'type' => 'Business',
                'is_available' => true,
            ],
            [
                'title' => 'Lenovo Legion 5 Pro Gaming',
                'description' => 'High-performance gaming laptop with AMD Ryzen 7, NVIDIA RTX 4070, 32GB RAM, and 1TB SSD. Built for serious gamers.',
                'price' => 109999.00,
                'brand' => 'Lenovo',
                'processor' => 'AMD Ryzen 7 7745HX',
                'ram' => '32GB DDR5',
                'storage' => '1TB NVMe SSD',
                'type' => 'Gaming',
                'is_available' => true,
            ],
            [
                'title' => 'Microsoft Surface Laptop 5',
                'description' => 'Premium laptop with Intel Core i7, 16GB RAM, and 512GB SSD. Elegant design with excellent build quality.',
                'price' => 79999.00,
                'brand' => 'Microsoft',
                'processor' => 'Intel Core i7-1255U',
                'ram' => '16GB LPDDR5x',
                'storage' => '512GB SSD',
                'type' => 'Ultrabook',
                'is_available' => true,
            ],
            [
                'title' => 'Acer Predator Helios 16',
                'description' => 'Gaming powerhouse with Intel Core i9, NVIDIA RTX 4080, 32GB RAM, and 1TB SSD. Ultimate gaming experience.',
                'price' => 149999.00,
                'brand' => 'Acer',
                'processor' => 'Intel Core i9-13900HX',
                'ram' => '32GB DDR5',
                'storage' => '1TB NVMe SSD',
                'type' => 'Gaming',
                'is_available' => true,
            ],
            [
                'title' => 'MacBook Air 15-inch M2',
                'description' => 'Apple\'s largest MacBook Air with M2 chip, 16GB unified memory, and 512GB SSD. Perfect balance of performance and portability.',
                'price' => 109999.00,
                'brand' => 'Apple',
                'processor' => 'Apple M2',
                'ram' => '16GB Unified Memory',
                'storage' => '512GB SSD',
                'type' => 'Ultrabook',
                'is_available' => true,
            ],
        ];

        foreach ($laptops as $laptop) {
            $laptop['quantity'] = rand(5, 25); // Random quantity between 5 and 25
            $laptop['category'] = 'Laptops'; // Set category for all products
            Product::create($laptop);
        }
    }
}
