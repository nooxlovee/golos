<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showProductsPage()
    {
        $products = Product::all();
        $category = Category::all();
        return view('pages.admin_products', compact('products', 'category'));
    }

    public function showProductPage($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.admin_one_product', compact('product'));
    }

    public function showCreateProductPage()
    {
        $categories = Category::all();
        return view('pages.admin_create', compact('categories'));
    }

    public function showEditProductPage($id)
    {
        $categories = Category::all();
        $product = Product::findOrFail($id);
        return view('pages.admin_edit', compact('product', 'categories'));
    }

    public function showDeleteProductPage($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.admin_delete', compact('product'));
    }

    public function showCategoriesPage()
    {
        $categories = Category::all();
        return view('pages.admin_categories', compact('categories'));
    }

    public function showCreateCategoryPage()
    {
        return view('pages.admin_category_create');
    }

    public function showEditCategoryPage($id)
    {
        $category = Category::findOrFail($id);
        return view('pages.admin_category_edit', compact('category'));
    }

    public function showDeleteCategoryPage($id)
    {
        $category = Category::findOrFail($id);
        return view('pages.admin_category_delete', compact('category'));
    }

    public function showOrdersPage()
    {
        $orders = \App\Models\Order::with('user', 'items.product')->orderBy('created_at', 'desc')->get();
        return view('pages.admin_orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, \App\Models\Order $order)
    {
        $request->validate([
            'status' => 'required|in:В обработке,Отменен,Выполнен',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back();
    }
}
