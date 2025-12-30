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
                'image_url' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB backlit mechanical keyboard with blue switches.',
                'price' => 89.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0, and SD card reader.',
                'price' => 45.50,
                'stock_quantity' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Laptop Stand',
                'description' => 'Adjustable aluminum laptop stand for better ergonomics.',
                'price' => 39.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Webcam HD',
                'description' => '1080p HD webcam with built-in microphone.',
                'price' => 59.99,
                'stock_quantity' => 25,
                'image_url' => 'https://images.unsplash.com/photo-1614624532983-4ce03382d63d?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Desk Lamp LED',
                'description' => 'Adjustable LED desk lamp with touch control and USB charging port.',
                'price' => 34.99,
                'stock_quantity' => 40,
                'image_url' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Monitor 27-inch',
                'description' => '27-inch Full HD monitor with IPS panel and 75Hz refresh rate.',
                'price' => 199.99,
                'stock_quantity' => 15,
                'image_url' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'External SSD 1TB',
                'description' => 'Portable 1TB SSD with USB 3.2 Gen 2 for fast file transfers.',
                'price' => 119.99,
                'stock_quantity' => 20,
                'image_url' => 'https://images.unsplash.com/photo-1531492746076-161ca9bcad58?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Noise Cancelling Headphones',
                'description' => 'Over-ear wireless headphones with active noise cancellation.',
                'price' => 149.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Wireless Charger',
                'description' => 'Fast wireless charging pad compatible with Qi-enabled devices.',
                'price' => 24.99,
                'stock_quantity' => 60,
                'image_url' => 'https://images.unsplash.com/photo-1591290619762-d1eb58612f99?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Portable Power Bank',
                'description' => '20000mAh portable power bank with dual USB ports.',
                'price' => 39.99,
                'stock_quantity' => 35,
                'image_url' => 'https://images.unsplash.com/photo-1609592557087-f84b859c42e2?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'HDMI Cable 6ft',
                'description' => 'High-speed HDMI cable supporting 4K@60Hz.',
                'price' => 12.99,
                'stock_quantity' => 100,
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable waterproof Bluetooth speaker with 10-hour battery life.',
                'price' => 49.99,
                'stock_quantity' => 45,
                'image_url' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Gaming Mouse Pad',
                'description' => 'Large extended gaming mouse pad with non-slip rubber base.',
                'price' => 19.99,
                'stock_quantity' => 70,
                'image_url' => 'https://images.unsplash.com/photo-1612198188060-c7c2a3b66eae?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Cable Management Box',
                'description' => 'Organize and hide cables with this sleek cable management box.',
                'price' => 16.99,
                'stock_quantity' => 55,
                'image_url' => 'https://images.unsplash.com/photo-1591370874773-6702e8f12fd8?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Screen Cleaning Kit',
                'description' => 'Professional screen cleaning kit with microfiber cloth and solution.',
                'price' => 14.99,
                'stock_quantity' => 80,
                'image_url' => 'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Ergonomic Chair Cushion',
                'description' => 'Memory foam seat cushion for office chairs.',
                'price' => 32.99,
                'stock_quantity' => 1, // Low stock for testing
                'image_url' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=400&fit=crop',
            ],
            [
                'name' => 'Smartphone Stand',
                'description' => 'Adjustable phone stand for desk with anti-slip base.',
                'price' => 9.99,
                'stock_quantity' => 90,
                'image_url' => 'https://images.unsplash.com/photo-1622782914767-404fb9ab3f57?w=400&h=400&fit=crop',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate($product);
        }
    }
}
