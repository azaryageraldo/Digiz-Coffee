<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Table;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get all tables and menus
        $tables = Table::all();
        $menus = Menu::all();
        $user = User::first(); // Admin user

        if ($tables->isEmpty() || $menus->isEmpty()) {
            $this->command->warn('Please run TableSeeder and MenuSeeder first!');
            return;
        }

        // Create 15 sample orders with different statuses and dates
        $orderData = [
            // Today's orders
            [
                'date' => Carbon::today(),
                'status' => 'selesai',
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '081234567890',
                'customer_email' => 'budi@example.com',
            ],
            [
                'date' => Carbon::today()->subHours(2),
                'status' => 'diproses',
                'customer_name' => 'Siti Nurhaliza',
                'customer_phone' => '081234567891',
                'customer_email' => null,
            ],
            [
                'date' => Carbon::today()->subHours(1),
                'status' => 'pending',
                'customer_name' => null,
                'customer_phone' => null,
                'customer_email' => null,
            ],
            [
                'date' => Carbon::today()->subHours(3),
                'status' => 'selesai',
                'customer_name' => 'Ahmad Rizki',
                'customer_phone' => '081234567892',
                'customer_email' => 'ahmad@example.com',
            ],
            
            // Yesterday's orders
            [
                'date' => Carbon::yesterday()->setTime(10, 30),
                'status' => 'selesai',
                'customer_name' => 'Dewi Lestari',
                'customer_phone' => '081234567893',
                'customer_email' => 'dewi@example.com',
            ],
            [
                'date' => Carbon::yesterday()->setTime(14, 15),
                'status' => 'selesai',
                'customer_name' => 'Eko Prasetyo',
                'customer_phone' => '081234567894',
                'customer_email' => null,
            ],
            [
                'date' => Carbon::yesterday()->setTime(16, 45),
                'status' => 'selesai',
                'customer_name' => null,
                'customer_phone' => null,
                'customer_email' => null,
            ],
            
            // This week's orders
            [
                'date' => Carbon::now()->subDays(3)->setTime(11, 0),
                'status' => 'selesai',
                'customer_name' => 'Fitri Handayani',
                'customer_phone' => '081234567895',
                'customer_email' => 'fitri@example.com',
            ],
            [
                'date' => Carbon::now()->subDays(4)->setTime(13, 30),
                'status' => 'selesai',
                'customer_name' => 'Gunawan Wijaya',
                'customer_phone' => '081234567896',
                'customer_email' => null,
            ],
            [
                'date' => Carbon::now()->subDays(5)->setTime(15, 20),
                'status' => 'selesai',
                'customer_name' => 'Hani Permata',
                'customer_phone' => '081234567897',
                'customer_email' => 'hani@example.com',
            ],
            
            // This month's orders
            [
                'date' => Carbon::now()->subDays(10)->setTime(12, 0),
                'status' => 'selesai',
                'customer_name' => 'Indra Kusuma',
                'customer_phone' => '081234567898',
                'customer_email' => null,
            ],
            [
                'date' => Carbon::now()->subDays(15)->setTime(14, 30),
                'status' => 'selesai',
                'customer_name' => 'Joko Widodo',
                'customer_phone' => '081234567899',
                'customer_email' => 'joko@example.com',
            ],
            [
                'date' => Carbon::now()->subDays(20)->setTime(16, 0),
                'status' => 'selesai',
                'customer_name' => null,
                'customer_phone' => null,
                'customer_email' => null,
            ],
            [
                'date' => Carbon::now()->subDays(25)->setTime(11, 45),
                'status' => 'selesai',
                'customer_name' => 'Kartika Sari',
                'customer_phone' => '081234567800',
                'customer_email' => 'kartika@example.com',
            ],
            [
                'date' => Carbon::now()->subDays(28)->setTime(13, 15),
                'status' => 'selesai',
                'customer_name' => 'Lukman Hakim',
                'customer_phone' => '081234567801',
                'customer_email' => null,
            ],
        ];

        foreach ($orderData as $data) {
            // Random table
            $table = $tables->random();
            
            // Create random order items (2-4 items)
            $itemCount = rand(2, 4);
            $selectedMenus = $menus->random($itemCount);
            
            $subtotal = 0;
            $orderItems = [];
            
            foreach ($selectedMenus as $menu) {
                $quantity = rand(1, 3);
                $itemSubtotal = $menu->price * $quantity;
                $subtotal += $itemSubtotal;
                
                $orderItems[] = [
                    'menu_id' => $menu->id,
                    'quantity' => $quantity,
                    'price' => $menu->price,
                    'subtotal' => $itemSubtotal,
                    'notes' => rand(0, 3) == 0 ? 'Pedas sedang' : null,
                ];
            }
            
            // Calculate tax (10%)
            $tax = $subtotal * 0.1;
            $total = $subtotal + $tax;
            
            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'table_id' => $table->id,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => $data['status'],
                'payment_status' => 'lunas', // All orders are paid
                'notes' => rand(0, 5) == 0 ? 'Tolong segera, saya terburu-buru' : null,
                'created_at' => $data['date'],
                'updated_at' => $data['date'],
            ]);
            
            // Create order items
            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                    'notes' => $item['notes'],
                    'created_at' => $data['date'],
                    'updated_at' => $data['date'],
                ]);
            }
            
            // Create payment (all orders are paid via QRIS or E-Wallet)
            $paymentMethods = ['qris', 'e-wallet'];
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'amount' => $total,
                'status' => 'success',
                'transaction_id' => 'TRX' . strtoupper(uniqid()),
                'qrcode' => $paymentMethod == 'qris' ? 'qr_' . uniqid() . '.png' : null,
                'payment_url' => null,
                'paid_at' => $data['date']->copy()->subMinutes(5), // Paid 5 minutes before order created
                'metadata' => json_encode([
                    'gateway' => $paymentMethod == 'qris' ? 'QRIS Indonesia' : 'GoPay',
                    'reference' => 'REF' . rand(100000, 999999),
                ]),
                'created_at' => $data['date']->copy()->subMinutes(5),
                'updated_at' => $data['date']->copy()->subMinutes(5),
            ]);
            
            $customerName = $data['customer_name'] ?? 'Guest';
            $orderDate = $data['date']->format('Y-m-d H:i');
            $this->command->info("Created order #{$order->id} for {$customerName} on {$orderDate}");
        }
        
        $this->command->info('✅ Order seeder completed successfully!');
    }
}
