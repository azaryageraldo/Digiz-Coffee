<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display menu catalog for customers
     */
    public function index(Request $request)
    {
        // Get all categories for filter
        $categories = Category::orderBy('name')->get();

        // Build query for available menus
        $query = Menu::with('category')
            ->where('status', 'tersedia');

        // Filter by category if selected
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Get menus
        $menus = $query->orderBy('name')->get();

        // Prepare menus for JavaScript
        $menusJson = $menus->map(function($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'category' => $menu->category->name,
                'category_id' => $menu->category_id
            ];
        })->values();

        // Get cart from session
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('customer.menu.index', compact('menus', 'menusJson', 'categories', 'cart', 'cartCount'));
    }

    /**
     * Display individual menu detail
     */
    public function show($id)
    {
        $menu = Menu::with('category')->findOrFail($id);

        // Check if menu is available
        if ($menu->status !== 'tersedia') {
            abort(404, 'Menu tidak tersedia');
        }

        // Get cart from session
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('customer.menu.show', compact('menu', 'cart', 'cartCount'));
    }

    // Cart methods moved to CartController
}
