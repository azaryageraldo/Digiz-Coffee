<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $tableNumber = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            Table::create([
                'table_number' => $tableNumber,
                'barcode' => 'TABLE-' . $tableNumber . '-' . now()->timestamp,
                'status' => 'kosong',
                'capacity' => $i <= 4 ? 2 : ($i <= 8 ? 4 : 6),
            ]);
        }
    }
}
