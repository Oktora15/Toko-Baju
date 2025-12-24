<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TokoBajuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Categories for Clothing
        $categories = [
            'Pakaian Pria',
            'Pakaian Wanita',
            'Pakaian Anak',
            'Batik & Tenun',
            'Aksesoris Fashion',
            'Jaket & Outerwear',
            'Sepatu & Sandal',
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::firstOrCreate(
                ['name' => $cat],
                ['slug' => \Illuminate\Support\Str::slug($cat)]
            );
        }

        // 2. Create Owner User
        $owner = \App\Models\User::firstOrCreate(
            ['email' => 'owner@tokobaju.com'],
            [
                'name' => 'Kim Dokja',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'owner',
            ]
        );

        // 3. Create UMKM
        $umkm = \App\Models\Umkm::firstOrCreate(
            ['user_id' => $owner->id],
            [
                'name' => 'Toko Baju Official',
                'slug' => 'toko-baju-official',
                'address' => 'Jl. Sudirman No. 45, Jakarta Pusat',
                'contact' => '6281234567890',
                'description' => 'Menyediakan berbagai macam pakaian berkualitas dengan harga terjangkau.',
            ]
        );

        // 4. Create Dummy Products
        $productsData = [
            [
                'name' => 'Kemeja Flanel Kotak',
                'price' => 150000,
                'stock' => 50,
                'description' => 'Kemeja flanel bahan tebal dan nyaman dipakai sehari-hari.',
                'categories' => ['Pakaian Pria', 'Jaket & Outerwear'],
                'image' => 'products/flanel.jpg'
            ],
            [
                'name' => 'Gamis Syari Modern',
                'price' => 250000,
                'stock' => 30,
                'description' => 'Gamis wanita dengan bahan premium yang adem.',
                'categories' => ['Pakaian Wanita'],
                'image' => 'products/gamis.jpg'
            ],
            [
                'name' => 'Kaos Polos Cotton Combed 30s',
                'price' => 55000,
                'stock' => 100,
                'description' => 'Kaos polos standar distro, tidak panas.',
                'categories' => ['Pakaian Pria', 'Pakaian Wanita'],
                'image' => 'products/kaos.jpg'
            ],
            [
                'name' => 'Batik Pekalongan Lengan Panjang',
                'price' => 180000,
                'stock' => 25,
                'description' => 'Kemeja batik motif tradisional cocok untuk acara formal.',
                'categories' => ['Pakaian Pria', 'Batik & Tenun'],
                'image' => 'products/batik.jpg'
            ],
            [
                'name' => 'Coat Panjang Putih',
                'price' => 850000,
                'stock' => 10,
                'description' => 'Coat panjang elegan berwarna putih, cocok untuk musim dingin atau gaya formal.',
                'categories' => ['Pakaian Pria', 'Pakaian Wanita', 'Jaket & Outerwear'],
                'image' => 'products/coat.jpg'
            ],
            [
                'name' => 'Sepatu Sneakers Putih',
                'price' => 350000,
                'stock' => 45,
                'description' => 'Sneakers casual putih yang nyaman dipakai jalan jauh.',
                'categories' => ['Sepatu & Sandal', 'Aksesoris Fashion'],
                'image' => 'products/shoes.jpg'
            ],
            [
                'name' => 'Topi Baseball Hitam',
                'price' => 75000,
                'stock' => 80,
                'description' => 'Topi baseball polos warna hitam, bahan kanvas.',
                'categories' => ['Aksesoris Fashion', 'Pakaian Pria'],
                'image' => 'products/topi.jpg'
            ]
        ];

        foreach ($productsData as $data) {
            $product = $umkm->products()->create([
                'name' => $data['name'],
                'slug' => \Illuminate\Support\Str::slug($data['name']),
                'price' => $data['price'],
                'stock' => $data['stock'],
                'description' => $data['description'],
            ]);

            // Attach categories
            $catIds = \App\Models\Category::whereIn('name', $data['categories'])->pluck('id');
            $product->categories()->attach($catIds);
            
            // Add Image
            if (isset($data['image'])) {
                $product->images()->create([
                    'image_path' => $data['image']
                ]);
            }
        }
    }
}
