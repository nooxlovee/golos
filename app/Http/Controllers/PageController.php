<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function showMainPage()
    {
        $products = Product::all();
        return view('pages.main', compact('products'));
    }

    public function showProductPage($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.product', compact('product'));
    }

    public function showCatalogPage(Request $request)
    {
        $request->validate([
            'category' => 'nullable|integer|exists:categories,id',
        ]);

        $selectedCategoryId = $request->integer('category');
        $categories = Category::orderBy('title')->get();

        $productsQuery = Product::with('category')->orderBy('created_at', 'desc');

        if ($selectedCategoryId) {
            $productsQuery->where('category_id', $selectedCategoryId);
        }

        $products = $productsQuery->get();

        return view('pages.catalog', compact('products', 'categories', 'selectedCategoryId'));
    }

    public function showRegisterPage()
    {
        return view('pages.register');
    }

    public function showLoginPage()
    {
        return view('pages.login');
    }

    public function showProfilePage()
    {
        $user = auth()->user();
        $orders = $user ? $user->orders()->with('items.product')->latest()->take(5)->get() : collect();
        return view('pages.profile', compact('user', 'orders'));
    }

    public function showCartPage()
    {
        $cartItems = Auth::user()
            ->carts()
            ->with('product')
            ->whereHas('product')
            ->get();

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->count * $item->product->price;
        }
        return view('pages.cart', compact('cartItems', 'total'));
    }

    public function showOrdersPage()
    {
        $orders = Auth::user()->orders()->with('items.product')->orderBy('created_at', 'desc')->get();
        return view('pages.user_orders', compact('orders'));
    }

}
