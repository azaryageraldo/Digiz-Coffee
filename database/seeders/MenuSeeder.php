<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            // Makanan
            [
                'category_id' => 1,
                'name' => 'Nasi Goreng Spesial',
                'slug' => 'nasi-goreng-spesial',
                'description' => 'Nasi goreng dengan telur, ayam, dan sayuran',
                'price' => 25000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 1,
                'name' => 'Mie Goreng',
                'slug' => 'mie-goreng',
                'description' => 'Mie goreng dengan sayuran segar',
                'price' => 20000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 1,
                'name' => 'Ayam Geprek',
                'slug' => 'ayam-geprek',
                'description' => 'Ayam goreng geprek dengan sambal pedas',
                'price' => 22000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 1,
                'name' => 'Soto Ayam',
                'slug' => 'soto-ayam',
                'description' => 'Soto ayam dengan kuah kuning yang gurih',
                'price' => 18000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 1,
                'name' => 'Nasi Uduk',
                'slug' => 'nasi-uduk',
                'description' => 'Nasi uduk dengan lauk lengkap',
                'price' => 15000,
                'status' => 'tersedia',
            ],

            // Minuman
            [
                'category_id' => 2,
                'name' => 'Es Teh Manis',
                'slug' => 'es-teh-manis',
                'description' => 'Teh manis dingin yang menyegarkan',
                'price' => 5000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 2,
                'name' => 'Es Jeruk',
                'slug' => 'es-jeruk',
                'description' => 'Jus jeruk segar dengan es batu',
                'price' => 8000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 2,
                'name' => 'Kopi Hitam',
                'slug' => 'kopi-hitam',
                'description' => 'Kopi hitam original tanpa gula',
                'price' => 10000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 2,
                'name' => 'Cappuccino',
                'slug' => 'cappuccino',
                'description' => 'Kopi cappuccino dengan foam susu',
                'price' => 15000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 2,
                'name' => 'Jus Alpukat',
                'slug' => 'jus-alpukat',
                'description' => 'Jus alpukat segar dengan susu',
                'price' => 12000,
                'status' => 'tersedia',
            ],

            // Snack
            [
                'category_id' => 3,
                'name' => 'Pisang Goreng',
                'slug' => 'pisang-goreng',
                'description' => 'Pisang goreng crispy dengan taburan gula',
                'price' => 10000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 3,
                'name' => 'Tahu Isi',
                'slug' => 'tahu-isi',
                'description' => 'Tahu goreng isi sayuran',
                'price' => 8000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 3,
                'name' => 'Kentang Goreng',
                'slug' => 'kentang-goreng',
                'description' => 'French fries dengan saus sambal',
                'price' => 12000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 3,
                'name' => 'Risoles',
                'slug' => 'risoles',
                'description' => 'Risoles isi sayuran dan daging',
                'price' => 15000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => 3,
                'name' => 'Lumpia Basah',
                'slug' => 'lumpia-basah',
                'description' => 'Lumpia basah dengan isian rebung',
                'price' => 10000,
                'status' => 'tersedia',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
