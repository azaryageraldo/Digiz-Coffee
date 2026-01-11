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
                'name' => 'Makanan',
                'slug' => 'makanan',
                'description' => 'Menu makanan utama dan pendamping',
            ],
            [
                'name' => 'Minuman',
                'slug' => 'minuman',
                'description' => 'Berbagai pilihan minuman segar',
            ],
            [
                'name' => 'Snack',
                'slug' => 'snack',
                'description' => 'Camilan dan makanan ringan',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
