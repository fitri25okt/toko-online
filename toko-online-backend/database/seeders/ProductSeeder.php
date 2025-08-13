<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();

        $products = [
            // Elektronik
            [
                'name' => 'Smartphone Samsung Galaxy A54',
                'description' => 'Smartphone dengan kamera 50MP, RAM 8GB, dan storage 256GB. Layar Super AMOLED 6.4 inch dengan refresh rate 120Hz.',
                'short_description' => 'Smartphone premium dengan kamera canggih',
                'price' => 5999000,
                'sale_price' => 5499000,
                'sku' => 'SM-A545F',
                'stock_quantity' => 25,
                'category_id' => $categories->where('name', 'Elektronik')->first()->id,
                'featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=500',
                    'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=500'
                ],
                'average_rating' => 4.5,
                'rating_count' => 128
            ],
            [
                'name' => 'Laptop ASUS VivoBook 15',
                'description' => 'Laptop dengan prosesor Intel Core i5, RAM 8GB, SSD 512GB. Cocok untuk kerja dan gaming ringan.',
                'short_description' => 'Laptop performa tinggi untuk produktivitas',
                'price' => 8999000,
                'sku' => 'X515EA-BR522TS',
                'stock_quantity' => 15,
                'category_id' => $categories->where('name', 'Elektronik')->first()->id,
                'featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=500'
                ],
                'average_rating' => 4.3,
                'rating_count' => 89
            ],
            [
                'name' => 'Earbuds Wireless Sony WF-1000XM4',
                'description' => 'True wireless earbuds dengan noise cancelling terbaik di kelasnya. Battery life hingga 8 jam.',
                'short_description' => 'Earbuds wireless premium dengan noise cancelling',
                'price' => 3499000,
                'sale_price' => 2999000,
                'sku' => 'WF1000XM4B',
                'stock_quantity' => 40,
                'category_id' => $categories->where('name', 'Elektronik')->first()->id,
                'images' => [
                    'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=500'
                ],
                'average_rating' => 4.7,
                'rating_count' => 256
            ],

            // Fashion
            [
                'name' => 'Kaos Polos Premium Cotton Combed',
                'description' => 'Kaos polos berbahan cotton combed 30s yang nyaman dan berkualitas. Tersedia berbagai warna.',
                'short_description' => 'Kaos polos premium berbahan cotton combed',
                'price' => 89000,
                'sale_price' => 69000,
                'sku' => 'KAOS-POLOS-001',
                'stock_quantity' => 100,
                'category_id' => $categories->where('name', 'Fashion')->first()->id,
                'featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500'
                ],
                'average_rating' => 4.2,
                'rating_count' => 45
            ],
            [
                'name' => 'Jeans Slim Fit Denim',
                'description' => 'Celana jeans slim fit berbahan denim berkualitas tinggi. Nyaman digunakan sehari-hari.',
                'short_description' => 'Celana jeans slim fit premium',
                'price' => 299000,
                'sku' => 'JEANS-SF-001',
                'stock_quantity' => 50,
                'category_id' => $categories->where('name', 'Fashion')->first()->id,
                'images' => [
                    'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500'
                ],
                'average_rating' => 4.4,
                'rating_count' => 67
            ],

            // Rumah & Taman
            [
                'name' => 'Set Peralatan Masak Anti Lengket',
                'description' => 'Set lengkap peralatan masak dengan lapisan anti lengket. Terdiri dari wajan, panci, dan spatula.',
                'short_description' => 'Set peralatan masak anti lengket lengkap',
                'price' => 599000,
                'sale_price' => 449000,
                'sku' => 'COOKWARE-SET-01',
                'stock_quantity' => 30,
                'category_id' => $categories->where('name', 'Rumah & Taman')->first()->id,
                'featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=500'
                ],
                'average_rating' => 4.6,
                'rating_count' => 112
            ],

            // Olahraga
            [
                'name' => 'Sepatu Lari Nike Air Zoom',
                'description' => 'Sepatu lari dengan teknologi Zoom Air untuk kenyamanan maksimal saat berlari.',
                'short_description' => 'Sepatu lari premium dengan teknologi Zoom Air',
                'price' => 1299000,
                'sku' => 'NIKE-ZOOM-001',
                'stock_quantity' => 20,
                'category_id' => $categories->where('name', 'Olahraga')->first()->id,
                'images' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500'
                ],
                'average_rating' => 4.8,
                'rating_count' => 89
            ],
            [
                'name' => 'Matras Yoga Premium TPE',
                'description' => 'Matras yoga berbahan TPE ramah lingkungan dengan grip yang kuat dan bantalan yang nyaman.',
                'short_description' => 'Matras yoga premium anti slip',
                'price' => 199000,
                'sale_price' => 159000,
                'sku' => 'YOGA-MAT-TPE',
                'stock_quantity' => 35,
                'category_id' => $categories->where('name', 'Olahraga')->first()->id,
                'images' => [
                    'https://images.unsplash.com/photo-1506629905607-d45731c7d6cf?w=500'
                ],
                'average_rating' => 4.5,
                'rating_count' => 73
            ],

            // Kesehatan & Kecantikan
            [
                'name' => 'Serum Vitamin C 20%',
                'description' => 'Serum wajah dengan kandungan Vitamin C 20% untuk mencerahkan dan mencegah penuaan dini.',
                'short_description' => 'Serum vitamin C untuk kulit cerah dan sehat',
                'price' => 149000,
                'sku' => 'SERUM-VIT-C20',
                'stock_quantity' => 60,
                'category_id' => $categories->where('name', 'Kesehatan & Kecantikan')->first()->id,
                'featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1570194065650-d99fb4beaa7a?w=500'
                ],
                'average_rating' => 4.4,
                'rating_count' => 156
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}