<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    /**
     * Show checkout page with cart summary
     */
    public function index()
    {
        // Get cart from session
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('customer.menu.index')
                ->with('error', 'Keranjang Anda kosong. Silakan tambahkan menu terlebih dahulu.');
        }

        // Get table info from session
        $tableNumber = session('table_number');
        $tableId = session('table_id');

        // Calculate totals (no tax)
        $subtotal = 0;
        $cartItems = [];

        foreach ($cart as $item) {
            $menu = Menu::find($item['id']);
            if ($menu) {
                $itemSubtotal = $menu->price * $item['quantity'];
                $subtotal += $itemSubtotal;
                
                $cartItems[] = [
                    'menu' => $menu,
                    'quantity' => $item['quantity'],
                    'note' => $item['note'] ?? null,
                    'subtotal' => $itemSubtotal
                ];
            }
        }

        // No tax - total equals subtotal
        $tax = 0;
        $total = $subtotal;

        return view('customer.checkout.index', compact(
            'cartItems',
            'subtotal',
            'tax',
            'total',
            'tableNumber',
            'tableId'
        ));
    }

    /**
     * Process checkout and create order with Midtrans payment
     */
    public function process(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        // Get cart from session
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('customer.menu.index')
                ->with('error', 'Keranjang Anda kosong.');
        }

        // Get table info from session
        $tableId = session('table_id');
        $tableNumber = session('table_number');
        
        if (!$tableId) {
            return redirect()->route('table.unavailable')
                ->with('error', 'Session meja tidak valid.');
        }

        try {
            DB::beginTransaction();

            // Calculate totals (no tax)
            $subtotal = 0;
            $orderItems = [];
            $itemDetails = []; // For Midtrans

            foreach ($cart as $item) {
                $menu = Menu::find($item['id']);
                if ($menu) {
                    $itemSubtotal = $menu->price * $item['quantity'];
                    $subtotal += $itemSubtotal;
                    
                    $orderItems[] = [
                        'menu_id' => $menu->id,
                        'quantity' => $item['quantity'],
                        'price' => $menu->price,
                        'subtotal' => $itemSubtotal,
                        'notes' => $item['note'] ?? null
                    ];

                    // Prepare item details for Midtrans
                    $itemDetails[] = [
                        'id' => $menu->id,
                        'price' => (int) $menu->price,
                        'quantity' => $item['quantity'],
                        'name' => $menu->name
                    ];
                }
            }

            // No tax - total equals subtotal
            $tax = 0;
            $total = $subtotal;

            // Create Order
            $order = Order::create([
                'user_id' => null, // Customer order (no user)
                'table_id' => $tableId,
                'session_token' => session('table_session_token'),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'] ?? null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'belum',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create Order Items
            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                    'notes' => $item['notes'],
                ]);
            }

            // Create unique transaction ID
            $transactionId = 'ORDER-' . $order->id . '-' . time();

            // Prepare Midtrans transaction parameters
            $customerDetails = [
                'first_name' => $validated['customer_name'],
                'email' => $validated['customer_email'] ?? 'noreply@digizcoffee.com',
            ];
            
            // Add phone only if provided
            if (!empty($validated['customer_phone'])) {
                $customerDetails['phone'] = $validated['customer_phone'];
            }
            
            $params = [
                'transaction_details' => [
                    'order_id' => $transactionId,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
                'callbacks' => [
                    'finish' => route('payment.finish'),
                    'unfinish' => route('payment.unfinish'),
                    'error' => route('payment.error'),
                ]
            ];

            // Get Snap Token from Midtrans
            $snapToken = Snap::getSnapToken($params);

            // Create Payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'midtrans',
                'amount' => $total,
                'status' => 'pending',
                'transaction_id' => $transactionId,
                'metadata' => json_encode([
                    'snap_token' => $snapToken,
                    'customer_name' => $validated['customer_name'],
                    'table_number' => $tableNumber,
                ]),
            ]);

            DB::commit();

            // Return view with snap token
            return view('customer.checkout.payment', compact('snapToken', 'order'));

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show payment success page
     */
    public function success($orderId)
    {
        $order = Order::with(['orderItems.menu', 'table', 'payment'])
            ->where('id', $orderId)
            ->where('table_id', session('table_id'))
            ->firstOrFail();

        // Clear cart after successful payment
        session()->forget('cart');

        return view('customer.checkout.success', compact('order'));
    }

    /**
     * Handle Midtrans payment notification (webhook)
     */
    public function callback(Request $request)
    {
        try {
            // Log incoming request
            \Log::info('Midtrans Callback Received', [
                'order_id' => $request->order_id,
                'transaction_status' => $request->transaction_status,
                'payment_type' => $request->payment_type,
                'gross_amount' => $request->gross_amount,
            ]);

            $serverKey = config('services.midtrans.server_key');
            $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
            
            // Verify signature
            if ($hashed !== $request->signature_key) {
                \Log::error('Midtrans Invalid Signature', [
                    'expected' => $hashed,
                    'received' => $request->signature_key
                ]);
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            // Find payment by transaction_id
            $payment = Payment::where('transaction_id', $request->order_id)->first();
            
            if (!$payment) {
                \Log::error('Payment not found', ['transaction_id' => $request->order_id]);
                return response()->json(['message' => 'Payment not found'], 404);
            }

            $order = $payment->order;

            // Update payment status based on Midtrans response
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                $payment->update([
                    'status' => 'success',
                    'paid_at' => now(),
                ]);
                
                $order->update([
                    'payment_status' => 'lunas',
                    'status' => 'diproses',
                ]);
                
                \Log::info('Payment Success', [
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'status' => 'lunas'
                ]);
            } elseif ($request->transaction_status == 'pending') {
                $payment->update(['status' => 'pending']);
                \Log::info('Payment Pending', ['order_id' => $order->id]);
            } elseif (in_array($request->transaction_status, ['deny', 'expire', 'cancel'])) {
                $payment->update(['status' => 'failed']);
                $order->update(['status' => 'dibatalkan']);
                \Log::info('Payment Failed', ['order_id' => $order->id, 'reason' => $request->transaction_status]);
            }

            return response()->json(['message' => 'OK']);

        } catch (\Exception $e) {
            \Log::error('Midtrans Callback Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Handle payment finish redirect
     */
    public function finish(Request $request)
    {
        $orderId = $request->order_id;
        
        if ($orderId) {
            // Extract order ID from transaction ID (ORDER-{id}-{timestamp})
            $parts = explode('-', $orderId);
            if (count($parts) >= 2) {
                $orderIdNum = $parts[1];
                
                // Clear cart
                session()->forget('cart');
                
                return redirect()->route('customer.checkout.success', ['order' => $orderIdNum])
                    ->with('success', 'Pembayaran berhasil!');
            }
        }
        
        return redirect()->route('customer.menu.index')
            ->with('success', 'Pembayaran berhasil!');
    }

    /**
     * Handle payment unfinish redirect
     */
    public function unfinish(Request $request)
    {
        return view('customer.checkout.pending');
    }

    /**
     * Handle payment error redirect
     */
    public function error(Request $request)
    {
        return view('customer.checkout.error');
    }
}
