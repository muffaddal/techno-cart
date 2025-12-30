<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with 2.4GHz connection and long battery life.',
                'price' => 29.99,
                'stock_quantity' => 50,
                'image_url' => 'https://via.placeholder.com/300x300?text=Wireless+Mouse',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB backlit mechanical keyboard with blue switches.',
                'price' => 89.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://via.placeholder.com/300x300?text=Mechanical+Keyboard',
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0, and SD card reader.',
                'price' => 45.50,
                'stock_quantity' => 30,
                'image_url' => 'https://via.placeholder.com/300x300?text=USB-C+Hub',
            ],
            [
                'name' => 'Laptop Stand',
                'description' => 'Adjustable aluminum laptop stand for better ergonomics.',
                'price' => 39.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://via.placeholder.com/300x300?text=Laptop+Stand',
            ],
            [
                'name' => 'Webcam HD',
                'description' => '1080p HD webcam with built-in microphone.',
                'price' => 59.99,
                'stock_quantity' => 25,
                'image_url' => 'https://via.placeholder.com/300x300?text=Webcam+HD',
            ],
            [
                'name' => 'Desk Lamp LED',
                'description' => 'Adjustable LED desk lamp with touch control and USB charging port.',
                'price' => 34.99,
                'stock_quantity' => 40,
                'image_url' => 'https://via.placeholder.com/300x300?text=Desk+Lamp',
            ],
            [
                'name' => 'Monitor 27-inch',
                'description' => '27-inch Full HD monitor with IPS panel and 75Hz refresh rate.',
                'price' => 199.99,
                'stock_quantity' => 15,
                'image_url' => 'https://via.placeholder.com/300x300?text=Monitor+27inch',
            ],
            [
                'name' => 'External SSD 1TB',
                'description' => 'Portable 1TB SSD with USB 3.2 Gen 2 for fast file transfers.',
                'price' => 119.99,
                'stock_quantity' => 20,
                'image_url' => 'https://via.placeholder.com/300x300?text=External+SSD',
            ],
            [
                'name' => 'Noise Cancelling Headphones',
                'description' => 'Over-ear wireless headphones with active noise cancellation.',
                'price' => 149.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://via.placeholder.com/300x300?text=Headphones',
            ],
            [
                'name' => 'Wireless Charger',
                'description' => 'Fast wireless charging pad compatible with Qi-enabled devices.',
                'price' => 24.99,
                'stock_quantity' => 60,
                'image_url' => 'https://via.placeholder.com/300x300?text=Wireless+Charger',
            ],
            [
                'name' => 'Portable Power Bank',
                'description' => '20000mAh portable power bank with dual USB ports.',
                'price' => 39.99,
                'stock_quantity' => 35,
                'image_url' => 'https://via.placeholder.com/300x300?text=Power+Bank',
            ],
            [
                'name' => 'HDMI Cable 6ft',
                'description' => 'High-speed HDMI cable supporting 4K@60Hz.',
                'price' => 12.99,
                'stock_quantity' => 100,
                'image_url' => 'https://via.placeholder.com/300x300?text=HDMI+Cable',
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable waterproof Bluetooth speaker with 10-hour battery life.',
                'price' => 49.99,
                'stock_quantity' => 45,
                'image_url' => 'https://via.placeholder.com/300x300?text=Bluetooth+Speaker',
            ],
            [
                'name' => 'Gaming Mouse Pad',
                'description' => 'Large extended gaming mouse pad with non-slip rubber base.',
                'price' => 19.99,
                'stock_quantity' => 70,
                'image_url' => 'https://via.placeholder.com/300x300?text=Mouse+Pad',
            ],
            [
                'name' => 'Cable Management Box',
                'description' => 'Organize and hide cables with this sleek cable management box.',
                'price' => 16.99,
                'stock_quantity' => 55,
                'image_url' => 'https://via.placeholder.com/300x300?text=Cable+Box',
            ],
            [
                'name' => 'Screen Cleaning Kit',
                'description' => 'Professional screen cleaning kit with microfiber cloth and solution.',
                'price' => 14.99,
                'stock_quantity' => 80,
                'image_url' => 'https://via.placeholder.com/300x300?text=Cleaning+Kit',
            ],
            [
                'name' => 'Ergonomic Chair Cushion',
                'description' => 'Memory foam seat cushion for office chairs.',
                'price' => 32.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://via.placeholder.com/300x300?text=Chair+Cushion',
            ],
            [
                'name' => 'Smartphone Stand',
                'description' => 'Adjustable phone stand for desk with anti-slip base.',
                'price' => 9.99,
                'stock_quantity' => 90,
                'image_url' => 'https://via.placeholder.com/300x300?text=Phone+Stand',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
