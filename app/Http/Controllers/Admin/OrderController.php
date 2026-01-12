<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::with(['table', 'orderItems.menu', 'user']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by table
        if ($request->filled('table_id')) {
            $query->where('table_id', $request->table_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by customer name, phone, or order ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $search . '%');
            });
        }

        $orders = $query->latest()->paginate(10);
        $tables = Table::orderBy('table_number')->get();

        // Stats
        $totalOrders = Order::count();
        $ordersInProgress = Order::where('status', 'diproses')->count();
        $ordersCompleted = Order::where('status', 'selesai')->count();

        return view('admin.orders.index', compact('orders', 'tables', 'totalOrders', 'ordersInProgress', 'ordersCompleted'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['table', 'orderItems.menu', 'user']);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()
            ->with('success', 'Status pesanan berhasil diupdate menjadi ' . ucfirst($validated['status']) . '!');
    }

    /**
     * Print order for kitchen.
     */
    public function print(Order $order)
    {
        $order->load(['table', 'orderItems.menu', 'user']);
        
        return view('admin.orders.print', compact('order'));
    }
}
