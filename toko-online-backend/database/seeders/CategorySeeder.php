<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Produk elektronik dan gadget terbaru',
                'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400'
            ],
            [
                'name' => 'Fashion',
                'description' => 'Pakaian dan aksesoris fashion terkini',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400'
            ],
            [
                'name' => 'Rumah & Taman',
                'description' => 'Peralatan rumah tangga dan taman',
                'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400'
            ],
            [
                'name' => 'Olahraga',
                'description' => 'Peralatan dan perlengkapan olahraga',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400'
            ],
            [
                'name' => 'Kesehatan & Kecantikan',
                'description' => 'Produk kesehatan dan kecantikan',
                'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=400'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}