<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index()
    {
        return redirect()->route('admin.reports.transaction');
    }

    /**
     * Transaction Report
     */
    public function transactionReport(Request $request)
    {
        $dateFrom = $request->input('date_from', Carbon::today()->toDateString());
        $dateTo = $request->input('date_to', Carbon::today()->toDateString());

        // Get payments with orders
        $payments = Payment::with(['order.table'])
            ->whereBetween('paid_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->orderBy('paid_at', 'desc')
            ->get();

        // Calculate statistics
        $totalTransactions = $payments->count();
        $totalRevenue = $payments->sum('amount');
        $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Payment method breakdown
        $paymentMethods = $payments->groupBy('payment_method')->map(function ($group) {
            return [
                'count' => $group->count(),
                'total' => $group->sum('amount'),
            ];
        });

        // Most popular payment method
        $popularMethod = $paymentMethods->sortByDesc('count')->keys()->first() ?? '-';

        return view('admin.reports.transaction-report', compact(
            'payments',
            'totalTransactions',
            'totalRevenue',
            'averageTransaction',
            'paymentMethods',
            'popularMethod',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Order Report
     */
    public function orderReport(Request $request)
    {
        $dateFrom = $request->input('date_from', Carbon::today()->toDateString());
        $dateTo = $request->input('date_to', Carbon::today()->toDateString());

        // Get orders
        $orders = Order::with(['table', 'orderItems.menu'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->get();

        // Calculate statistics
        $totalOrders = $orders->count();
        $completedOrders = $orders->where('status', 'selesai')->count();
        $processingOrders = $orders->where('status', 'diproses')->count();

        // Orders per table
        $ordersByTable = $orders->groupBy('table_id')->map(function ($group) {
            return [
                'table' => $group->first()->table,
                'total_orders' => $group->count(),
                'total_revenue' => $group->sum('total'),
                'average' => $group->count() > 0 ? $group->sum('total') / $group->count() : 0,
            ];
        })->sortByDesc('total_orders')->take(10);

        // Most active table
        $mostActiveTable = $ordersByTable->first()['table']->table_number ?? '-';

        // Orders per menu
        $orderItems = OrderItem::with('menu')
            ->whereHas('order', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            })
            ->get();

        $ordersByMenu = $orderItems->groupBy('menu_id')->map(function ($group) {
            return [
                'menu' => $group->first()->menu,
                'total_orders' => $group->count(),
                'total_quantity' => $group->sum('quantity'),
                'total_revenue' => $group->sum('subtotal'),
            ];
        })->sortByDesc('total_orders')->take(10);

        return view('admin.reports.order-report', compact(
            'orders',
            'totalOrders',
            'completedOrders',
            'processingOrders',
            'ordersByTable',
            'ordersByMenu',
            'mostActiveTable',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Best Selling Menu Report
     */
    public function bestSellingMenu(Request $request)
    {
        $dateFrom = $request->input('date_from', Carbon::today()->toDateString());
        $dateTo = $request->input('date_to', Carbon::today()->toDateString());
        $sortBy = $request->input('sort_by', 'quantity'); // quantity or revenue

        // Get order items
        $orderItems = OrderItem::with(['menu.category'])
            ->whereHas('order', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            })
            ->get();

        // Group by menu
        $menuStats = $orderItems->groupBy('menu_id')->map(function ($group) {
            return [
                'menu' => $group->first()->menu,
                'total_quantity' => $group->sum('quantity'),
                'total_revenue' => $group->sum('subtotal'),
                'order_count' => $group->count(),
            ];
        });

        // Sort by selected criteria
        if ($sortBy === 'revenue') {
            $topMenus = $menuStats->sortByDesc('total_revenue')->take(10);
        } else {
            $topMenus = $menuStats->sortByDesc('total_quantity')->take(10);
        }

        // Calculate totals for percentage
        $totalQuantity = $menuStats->sum('total_quantity');
        $totalRevenue = $menuStats->sum('total_revenue');

        // Add percentage to top menus
        $topMenus = $topMenus->map(function ($item) use ($totalQuantity, $totalRevenue, $sortBy) {
            $item['percentage'] = $sortBy === 'revenue'
                ? ($totalRevenue > 0 ? ($item['total_revenue'] / $totalRevenue) * 100 : 0)
                : ($totalQuantity > 0 ? ($item['total_quantity'] / $totalQuantity) * 100 : 0);
            return $item;
        });

        // Category breakdown
        $categoryStats = $orderItems->groupBy('menu.category_id')->map(function ($group) {
            return [
                'category' => $group->first()->menu->category->name ?? 'Uncategorized',
                'total_quantity' => $group->sum('quantity'),
                'total_revenue' => $group->sum('subtotal'),
            ];
        })->sortByDesc('total_revenue');

        // Top stats
        $topMenu = $topMenus->first();
        $topCategory = $categoryStats->first();

        return view('admin.reports.best-selling-report', compact(
            'topMenus',
            'categoryStats',
            'totalQuantity',
            'totalRevenue',
            'topMenu',
            'topCategory',
            'sortBy',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Export Transaction Report to PDF
     */
    public function exportTransactionPDF(Request $request)
    {
        $dateFrom = $request->input('date_from', Carbon::today()->toDateString());
        $dateTo = $request->input('date_to', Carbon::today()->toDateString());

        $payments = Payment::with(['order.table'])
            ->whereBetween('paid_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->orderBy('paid_at', 'desc')
            ->get();

        $totalTransactions = $payments->count();
        $totalRevenue = $payments->sum('amount');

        $pdf = Pdf::loadView('admin.reports.pdf.transaction-pdf', compact(
            'payments',
            'totalTransactions',
            'totalRevenue',
            'dateFrom',
            'dateTo'
        ));

        return $pdf->download('laporan-transaksi-' . $dateFrom . '-to-' . $dateTo . '.pdf');
    }

    /**
     * Export Order Report to PDF
     */
    public function exportOrderPDF(Request $request)
    {
        $dateFrom = $request->input('date_from', Carbon::today()->toDateString());
        $dateTo = $request->input('date_to', Carbon::today()->toDateString());

        $orders = Order::with(['table', 'orderItems.menu'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->get();

        $ordersByTable = $orders->groupBy('table_id')->map(function ($group) {
            return [
                'table' => $group->first()->table,
                'total_orders' => $group->count(),
                'total_revenue' => $group->sum('total'),
            ];
        })->sortByDesc('total_orders');

        $pdf = Pdf::loadView('admin.reports.pdf.order-pdf', compact(
            'orders',
            'ordersByTable',
            'dateFrom',
            'dateTo'
        ));

        return $pdf->download('laporan-pesanan-' . $dateFrom . '-to-' . $dateTo . '.pdf');
    }

    /**
     * Export Best Selling Menu to PDF
     */
    public function exportBestSellingPDF(Request $request)
    {
        $dateFrom = $request->input('date_from', Carbon::today()->toDateString());
        $dateTo = $request->input('date_to', Carbon::today()->toDateString());
        $sortBy = $request->input('sort_by', 'quantity');

        $orderItems = OrderItem::with(['menu.category'])
            ->whereHas('order', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
            })
            ->get();

        $menuStats = $orderItems->groupBy('menu_id')->map(function ($group) {
            return [
                'menu' => $group->first()->menu,
                'total_quantity' => $group->sum('quantity'),
                'total_revenue' => $group->sum('subtotal'),
            ];
        });

        if ($sortBy === 'revenue') {
            $topMenus = $menuStats->sortByDesc('total_revenue')->take(10);
        } else {
            $topMenus = $menuStats->sortByDesc('total_quantity')->take(10);
        }

        $pdf = Pdf::loadView('admin.reports.pdf.best-selling-pdf', compact(
            'topMenus',
            'sortBy',
            'dateFrom',
            'dateTo'
        ));

        return $pdf->download('laporan-menu-terlaris-' . $dateFrom . '-to-' . $dateTo . '.pdf');
    }
}
