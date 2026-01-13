<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Show order history page
     */
    public function history()
    {
        return view('customer.orders.history');
    }

    /**
     * Get orders data for current table session
     */
    public function data()
    {
        $tableId = session('table_id');
        $sessionToken = session('table_session_token');
        
        if (!$tableId || !$sessionToken) {
            return response()->json(['orders' => []]);
        }

        // Only get orders for current session token
        $orders = Order::with(['orderItems.menu', 'table', 'payment'])
            ->where('table_id', $tableId)
            ->where('session_token', $sessionToken)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['orders' => $orders]);
    }
}
