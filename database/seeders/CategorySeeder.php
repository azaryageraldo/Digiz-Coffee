<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Traditional Drink',
                'slug' => 'traditional-drink',
                'description' => 'Minuman tradisional yg menyegarkan',
            ],
            [
                'name' => 'Kopi Susu',
                'slug' => 'kopi-susu',
                'description' => 'Berbagai pilihan minuman susu kopi',
            ],
            [
                'name' => 'Snack',
                'slug' => 'snack',
                'description' => 'Camilan dan makanan ringan',
            ],
            [
                'name' => 'Signature Moctail Coffee',
                'slug' => 'signature-moctail-coffee',
                'description' => 'Kopi mocktail signature spesial',
            ],
            [
                'name' => 'Espresso Bassed',
                'slug' => 'espresso-bassed',
                'description' => 'Kopi berbasis espresso premium',
            ],
            [
                'name' => 'Main Course',
                'slug' => 'main-course',
                'description' => 'Menu makanan utama',
            ],
            [
                'name' => 'Signature Ice Cream',
                'slug' => 'signature-ice-cream',
                'description' => 'Es krim signature spesial',
            ],
            [
                'name' => 'Nasi Goreng',
                'slug' => 'nasi-goreng',
                'description' => 'Berbagai varian nasi goreng',
            ],
            [
                'name' => 'Milk Bassed',
                'slug' => 'milk-bassed',
                'description' => 'Minuman berbasis susu',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
