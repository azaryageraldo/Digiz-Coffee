<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's date range
        $today = Carbon::today();
        $todayEnd = Carbon::today()->endOfDay();

        // Total pesanan hari ini
        $todayOrders = Order::whereBetween('created_at', [$today, $todayEnd])->count();

        // Total pendapatan hari ini (dari payments yang lunas)
        $todayRevenue = Payment::where('status', 'success')
            ->whereBetween('paid_at', [$today, $todayEnd])
            ->sum('amount');

        // Total transaksi lunas
        $paidTransactions = Payment::where('status', 'success')->count();

        // Jumlah pesanan berdasarkan status
        $ordersByStatus = [
            'pending' => Order::where('status', 'pending')->count(),
            'diproses' => Order::where('status', 'diproses')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
            'dibatalkan' => Order::where('status', 'dibatalkan')->count(),
        ];

        // Menu terlaris berdasarkan jumlah pesanan
        $topMenusByQuantity = OrderItem::with('menu')
            ->selectRaw('menu_id, SUM(quantity) as total_quantity, COUNT(*) as order_count')
            ->groupBy('menu_id')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();

        // Menu terlaris berdasarkan pendapatan
        $topMenusByRevenue = OrderItem::with('menu')
            ->selectRaw('menu_id, SUM(subtotal) as total_revenue, SUM(quantity) as total_quantity')
            ->groupBy('menu_id')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        // Ringkasan data
        $summary = [
            'total_menus' => Menu::count(),
            'available_menus' => Menu::where('status', 'tersedia')->count(),
            'total_categories' => Category::count(),
            'total_tables' => Table::count(),
            'occupied_tables' => Table::where('status', 'terisi')->count(),
        ];

        // Pesanan terbaru (10 terakhir)
        $recentOrders = Order::with(['table', 'payment'])
            ->latest()
            ->take(10)
            ->get();

        // Chart data - Revenue per day (last 7 days)
        $revenueChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Payment::where('status', 'success')
                ->whereBetween('paid_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
                ->sum('amount');
            
            $revenueChart[] = [
                'date' => $date->format('d M'),
                'revenue' => $revenue
            ];
        }

        // Orders per day (last 7 days)
        $ordersChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Order::whereBetween('created_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
                ->count();
            
            $ordersChart[] = [
                'date' => $date->format('d M'),
                'count' => $count
            ];
        }

        return view('admin.dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'paidTransactions',
            'ordersByStatus',
            'topMenusByQuantity',
            'topMenusByRevenue',
            'summary',
            'recentOrders',
            'revenueChart',
            'ordersChart'
        ));
    }
}
