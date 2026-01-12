<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display cart page
     */
    public function index()
    {
        $cart = Session::get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return view('customer.cart.index', compact('cart', 'cartCount', 'cartTotal'));
    }

    /**
     * Add item to cart
     */
    public function addToCart(Request $request)
    {
        $menu = Menu::findOrFail($request->menu_id);

        if ($menu->status !== 'tersedia') {
            return response()->json([
                'success' => false,
                'message' => 'Menu tidak tersedia'
            ], 400);
        }

        $cart = Session::get('cart', []);

        // If item already in cart, update quantity and note
        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $request->quantity ?? 1;
            
            // Only update note if provided (and not empty)
            if ($request->has('note') && !empty($request->note)) {
                $cart[$menu->id]['note'] = $request->note;
            }
        } else {
            // Add new item to cart
            $cart[$menu->id] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $request->quantity ?? 1,
                'image' => $menu->image,
                'category' => $menu->category->name,
                'note' => $request->note ?? ''
            ];
        }

        Session::put('cart', $cart);
        Session::save(); // Ensure persistence

        return $this->getCartResponse($cart, 'Menu ditambahkan ke keranjang');
    }

    /**
     * Update cart item quantity
     */
    public function updateCart(Request $request)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$request->menu_id])) {
            $cart[$request->menu_id]['quantity'] = $request->quantity;

            if ($request->quantity <= 0) {
                unset($cart[$request->menu_id]);
            }

            Session::put('cart', $cart);
            Session::save();

            return $this->getCartResponse($cart, 'Keranjang diperbarui');
        }

        return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(Request $request)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$request->menu_id])) {
            unset($cart[$request->menu_id]);
            Session::put('cart', $cart);
            Session::save();

            return $this->getCartResponse($cart, 'Item dihapus dari keranjang');
        }

        return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
    }

    /**
     * Clear cart
     */
    public function clearCart()
    {
        Session::forget('cart');
        Session::save();

        return response()->json([
            'success' => true,
            'message' => 'Keranjang dikosongkan'
        ]);
    }

    /**
     * Helper to generate consistent cart response
     */
    private function getCartResponse($cart, $message = '')
    {
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return response()->json([
            'success' => true,
            'message' => $message,
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal,
            'cart' => $cart
        ]);
    }
}
