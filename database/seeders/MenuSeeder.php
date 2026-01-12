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
        // Helper to get category ID
        $cats = \App\Models\Category::all()->pluck('id', 'slug');

        $menus = [
            // Traditional Drink
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Jahe Rempah',
                'slug' => 'jahe-rempah',
                'description' => 'Jahe, sereh, slice lemon, pala, cengkeh dan air panas. Served with brown sugar.',
                'price' => 16000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Lemon Grass',
                'slug' => 'lemon-grass',
                'description' => 'Slice lemon, sereh dan air panas. Served with gula batu.',
                'price' => 15000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Susu Jahe',
                'slug' => 'susu-jahe',
                'description' => 'Jahe segar, skim dan air panas.',
                'price' => 15000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Wedang Uwuh',
                'slug' => 'wedang-uwuh',
                'description' => 'Spesial rempahan wedang uwuh served with gula batu.',
                'price' => 15000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Tea',
                'slug' => 'tea',
                'description' => 'Black tea hot/ice.',
                'price' => 7000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Kunyit Asam',
                'slug' => 'kunyit-asam',
                'description' => 'Racikan dari kunyit segar.',
                'price' => 14000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Beras Kencur',
                'slug' => 'beras-kencur',
                'description' => 'Racikan dari beras dan kencur segar.',
                'price' => 14000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Lemonade Mint',
                'slug' => 'lemonade-mint',
                'description' => 'Fresh lemon, mint dan mineral water.',
                'price' => 15000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['traditional-drink'] ?? 1,
                'name' => 'Mineral Water',
                'slug' => 'mineral-water',
                'description' => 'Mineral water 330ml.',
                'price' => 5000,
                'status' => 'tersedia',
            ],

            // Snack
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Singkong Goreng',
                'slug' => 'singkong-goreng',
                'description' => 'Potongan singkong di goreng krispi dengan taburan garlic disajikan dengan sambal kecombrang.',
                'price' => 17000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Talas Goreng',
                'slug' => 'talas-goreng',
                'description' => 'Ubi talas goreng served with sambal kecombrang.',
                'price' => 17000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Fried Banana Potato Flake',
                'slug' => 'fried-banana-potato-flake',
                'description' => 'Potongan pisang dibaluri dengan remahan kentang dengan rasa original.',
                'price' => 17000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Pisang Geprek',
                'slug' => 'pisang-geprek',
                'description' => 'Pisang goreng di geprek disajikan dengan sambal sagela.',
                'price' => 17000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Pisang Roll',
                'slug' => 'pisang-roll',
                'description' => 'Potongan pisang di gulung roti topping susu skm dan keju.',
                'price' => 18000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Smoke Banana',
                'slug' => 'smoke-banana',
                'description' => 'Pisang bakar disajikan dengan souse kopi caramel.',
                'price' => 18000,
                'status' => 'tersedia',
            ],

            // Signature Moctail Coffee
            [
                'category_id' => $cats['signature-moctail-coffee'] ?? 4,
                'name' => 'Sexy Beach',
                'slug' => 'sexy-beach',
                'description' => 'Cold brew, soda, fresh lemon and mint.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-moctail-coffee'] ?? 4,
                'name' => 'Red Exclipse',
                'slug' => 'red-exclipse',
                'description' => 'Cold brew, fresh strawberry, fresh lemon, soda, mint.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-moctail-coffee'] ?? 4,
                'name' => 'Tropical Island',
                'slug' => 'tropical-island',
                'description' => 'Cold brew, grape fruits, rose flower, fresh lemon, soda and mint.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-moctail-coffee'] ?? 4,
                'name' => 'Sweet Jungle',
                'slug' => 'sweet-jungle',
                'description' => 'Cold brew, lychee fruits, fresh lemon, soda and mint.',
                'price' => 24000,
                'status' => 'tersedia',
            ],

            // Espresso Bassed
            [
                'category_id' => $cats['espresso-bassed'] ?? 5,
                'name' => 'Caramel Macchiato',
                'slug' => 'caramel-macchiato',
                'description' => 'Espresso with steam milk fill up with sous caramel. Served hot/ice.',
                'price' => 25000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['espresso-bassed'] ?? 5,
                'name' => 'Cappuccino',
                'slug' => 'cappuccino-eb',
                'description' => 'Cappucino is made with equal parts of espresso and steam milk. Served hot/ice.',
                'price' => 23000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['espresso-bassed'] ?? 5,
                'name' => 'Mochaccino',
                'slug' => 'mochaccino',
                'description' => 'A combination of espresso, chocolate powder and steam milk. Served hot/ice.',
                'price' => 25000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['espresso-bassed'] ?? 5,
                'name' => 'Cafe Latte',
                'slug' => 'cafe-latte',
                'description' => 'Higher milk to espresso ratio than cappuccino with micro foam. Served hot/ice.',
                'price' => 23000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['espresso-bassed'] ?? 5,
                'name' => 'Spanish Latte',
                'slug' => 'spanish-latte',
                'description' => 'Espresso, skm, cinamon and steam milk. Served hot/ice.',
                'price' => 25000,
                'status' => 'tersedia',
            ],

            // Kopi Susu
            [
                'category_id' => $cats['kopi-susu'] ?? 2,
                'name' => 'Iris Coffee',
                'slug' => 'iris-coffee',
                'description' => 'Freshmilk, espresso based and iris coffee syrup.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['kopi-susu'] ?? 2,
                'name' => 'Butterscotch',
                'slug' => 'butterscotch',
                'description' => 'Freshmilk, espresso based, and butterscotch syrup.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['kopi-susu'] ?? 2,
                'name' => 'Kopsu Aren',
                'slug' => 'kopsu-aren',
                'description' => 'Freshmilk, espresso based, and palm sugar syrup.',
                'price' => 21000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['kopi-susu'] ?? 2,
                'name' => 'Kopsu Pandan',
                'slug' => 'kopsu-pandan',
                'description' => 'Freshmilk, espresso based, and pandan syrup.',
                'price' => 21000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['kopi-susu'] ?? 2,
                'name' => 'Salted Caramel',
                'slug' => 'salted-caramel',
                'description' => 'Freshmilk, espresso based, and salted caramel syrup.',
                'price' => 21000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['kopi-susu'] ?? 2,
                'name' => 'Kopsu Oreo',
                'slug' => 'kopsu-oreo',
                'description' => 'Freshmilk, espresso based, and oreo cake.',
                'price' => 21000,
                'status' => 'tersedia',
            ],

            // Additional Snacks
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Onion Ring',
                'slug' => 'onion-ring',
                'description' => 'Bawang Bombay di baluri tepung gurih disajikan dengan sous sambal/tomat.',
                'price' => 18000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'Chicken Mayo',
                'slug' => 'chicken-mayo',
                'description' => 'Potongan daging ayam di baluri tepung Krunchy toping mayonnaise dan biji black seasame disajikan dengan souse sambal/tomat.',
                'price' => 19000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['snack'] ?? 3,
                'name' => 'French Fries',
                'slug' => 'french-fries',
                'description' => 'Kentang goreng disajikan dengan souse tomat/sambal.',
                'price' => 17000,
                'status' => 'tersedia',
            ],

            // Main Course
            [
                'category_id' => $cats['main-course'] ?? 6,
                'name' => 'Bebek Goreng',
                'slug' => 'bebek-goreng',
                'description' => 'Fried duck breast/thigh served with sambal and lalapan excluded rice.',
                'price' => 29000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['main-course'] ?? 6,
                'name' => 'Ayam Negeri Goreng',
                'slug' => 'ayam-negeri-goreng',
                'description' => 'Fried chicken breast/thigh served with lalapan and sambal excluded rice.',
                'price' => 27000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['main-course'] ?? 6,
                'name' => 'Ayam Kampung Goreng',
                'slug' => 'ayam-kampung-goreng',
                'description' => 'Fried chicken breast/thigh served with sambal and lalapan excluded rice.',
                'price' => 35000,
                'status' => 'tersedia',
            ],

            // Signature Ice Cream
            [
                'category_id' => $cats['signature-ice-cream'] ?? 7,
                'name' => 'Milky Greentea',
                'slug' => 'milky-greentea',
                'description' => 'Freshmilk, greentea powder and ice cream with toping poky.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-ice-cream'] ?? 7,
                'name' => 'Milky Strawberry',
                'slug' => 'milky-strawberry',
                'description' => 'Freshmilk, strawberry powder and ice cream with toping poky.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-ice-cream'] ?? 7,
                'name' => 'Milky Oreo',
                'slug' => 'milky-oreo',
                'description' => 'Freshmilk, Oreo chocolate sandwich cookies and ice cream with toping poky.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-ice-cream'] ?? 7,
                'name' => 'Milky Chocolate',
                'slug' => 'milky-chocolate',
                'description' => 'Freshmilk, chocolate powder and ice cream with toping poky.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-ice-cream'] ?? 7,
                'name' => 'Milky Caramel',
                'slug' => 'milky-caramel',
                'description' => 'Freshmilk, souse caramel and ice cream with toping poky.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['signature-ice-cream'] ?? 7,
                'name' => 'Milky Vanilla',
                'slug' => 'milky-vanilla',
                'description' => 'Freshmilk, vanilla powder and ice cream with toping poky.',
                'price' => 24000,
                'status' => 'tersedia',
            ],

            // Nasi Goreng
            [
                'category_id' => $cats['nasi-goreng'] ?? 8,
                'name' => 'Nasi Goreng Kecombrang',
                'slug' => 'nasi-goreng-kecombrang',
                'description' => 'Nasi goreng dengan irisan bunga kecombrang segar dan daging ayam serta pelengkap telor ceplok, kerupuk dan lalapan.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['nasi-goreng'] ?? 8,
                'name' => 'Nasi Goreng Ayam',
                'slug' => 'nasi-goreng-ayam',
                'description' => 'Nasi goreng dengan irisan daging ayam serta mix vegetables dengan pelengkap sayap ayam, telor ceplok, lalapan dan kerupuk.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['nasi-goreng'] ?? 8,
                'name' => 'Nasi Goreng Seafood',
                'slug' => 'nasi-goreng-seafood',
                'description' => 'Nasi goreng dengan udang, cumi dan kerang. Pelengkap telor ceplok, lalapan dan kerupuk.',
                'price' => 24000,
                'status' => 'tersedia',
            ],

            // Milk Bassed
            [
                'category_id' => $cats['milk-bassed'] ?? 9,
                'name' => 'Chocolate Classic',
                'slug' => 'chocolate-classic',
                'description' => 'Chocolate with steam milk. Thicker in chocolate and deeper in flavor.',
                'price' => 21000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['milk-bassed'] ?? 9,
                'name' => 'Chocolate Original',
                'slug' => 'chocolate-original',
                'description' => 'Chocolate with steam milk. More milky and sweetness.',
                'price' => 19000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['milk-bassed'] ?? 9,
                'name' => 'Greentea Latte',
                'slug' => 'greentea-latte',
                'description' => 'Steam milk with greentea powder. Original taste without sugar.',
                'price' => 24000,
                'status' => 'tersedia',
            ],
            [
                'category_id' => $cats['milk-bassed'] ?? 9,
                'name' => 'Strawberry Latte',
                'slug' => 'strawberry-latte',
                'description' => 'Steam milk with strawberry powder. Sweetness and deeper in flavor.',
                'price' => 22000,
                'status' => 'tersedia',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
