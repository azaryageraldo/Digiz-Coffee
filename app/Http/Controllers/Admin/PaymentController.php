<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['order.table', 'order.user']);

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('paid_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('paid_at', '<=', $request->date_to);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Search by transaction ID, order ID, or customer name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', '%' . $search . '%')
                  ->orWhere('order_id', 'like', '%' . $search . '%')
                  ->orWhereHas('order', function($orderQuery) use ($search) {
                      $orderQuery->where('customer_name', 'like', '%' . $search . '%')
                                 ->orWhere('customer_phone', 'like', '%' . $search . '%');
                  });
            });
        }

        // Only show successful payments
        $query->where('status', 'success');

        $payments = $query->latest('paid_at')->paginate(10);

        // Stats
        $totalTransactions = Payment::where('status', 'success')->count();
        $todayRevenue = Payment::where('status', 'success')
            ->whereDate('paid_at', Carbon::today())
            ->sum('amount');
        $monthRevenue = Payment::where('status', 'success')
            ->whereYear('paid_at', Carbon::now()->year)
            ->whereMonth('paid_at', Carbon::now()->month)
            ->sum('amount');

        return view('admin.payments.index', compact('payments', 'totalTransactions', 'todayRevenue', 'monthRevenue'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $payment->load(['order.table', 'order.orderItems.menu', 'order.user']);
        
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Print receipt for customer.
     */
    public function receipt(Payment $payment)
    {
        $payment->load(['order.table', 'order.orderItems.menu', 'order.user']);
        
        return view('admin.payments.receipt', compact('payment'));
    }
}
