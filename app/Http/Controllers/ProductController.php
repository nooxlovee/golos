<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function storeProduct(Request $request) {
        $data = $request->validate([
            'title' => 'required',
            'price' => 'required|numeric|min:1',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $path = $request->file('image')->store('images', 'public');
        $data['image'] = $path;

        Product::create($data);
        return redirect()->route('admin.products');
    }

    public function updateProduct(Request $request, $id) {
        $data = $request->validate([
            'title' => 'required',
            'price' => 'required|numeric|min:1',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);

        if($request->hasFile('image')) {
            if($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('images', 'public');
            $data['image'] = $path;
        }

        $product->update($data);
        return redirect()->route('admin.products');
    }

    public function destroyProduct($id) {
        $product = Product::findOrFail($id);
        if($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products');
    }
}
