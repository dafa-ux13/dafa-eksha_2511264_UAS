<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kopinusantara.id'],
            [
                'name' => 'Admin KopiNusantara',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Roastery Nusantara No. 10, Purwakarta',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembeli@kopinusantara.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '089876543210',
                'address' => 'Jl. Veteran No. 25, Purwakarta',
            ]
        );

        $categoriesData = [
            [
                'name' => 'Single Origin Beans',
                'description' => 'Biji kopi tunggal dari berbagai daerah terbaik di Indonesia.',
            ],
            [
                'name' => 'House Blend',
                'description' => 'Racikan biji kopi khas untuk espresso dan kopi susu.',
            ],
            [
                'name' => 'Brewing Tools',
                'description' => 'Peralatan seduh manual seperti V60, gooseneck kettle, dan timbangan.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }

        $productsData = [
            [
                'category' => 'Single Origin Beans',
                'name' => 'Gayo Pantan Musara 200gr',
                'description' => 'Notes gula aren, jeruk nipis, dan body medium. Cocok untuk V60 dan tubruk.',
                'price' => 85000,
                'stock' => 25,
            ],
            [
                'category' => 'Single Origin Beans',
                'name' => 'Kintamani Bali Natural 200gr',
                'description' => 'Aroma floral dan citrus segar dengan aftertaste manis cokelat.',
                'price' => 90000,
                'stock' => 18,
            ],
            [
                'category' => 'House Blend',
                'name' => 'Nusantara Espresso Blend 500gr',
                'description' => 'Kombinasi arabika dan fine robusta yang tebal, creamy, dan seimbang.',
                'price' => 125000,
                'stock' => 30,
            ],
            [
                'category' => 'Brewing Tools',
                'name' => 'Ceramic V60 Dripper Size 02',
                'description' => 'Dripper keramik berkualitas untuk ekstraksi manual brew yang konsisten.',
                'price' => 145000,
                'stock' => 12,
            ],
        ];

        foreach ($productsData as $item) {
            $slug = Str::slug($item['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                ]
            );
        }
    }
}