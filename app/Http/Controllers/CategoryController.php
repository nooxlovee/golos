<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function storeCategory(Request $request) {
        $data = $request->validate([
            'title' => 'required|unique:categories,title',
        ]);

        Category::create($data);
        return redirect()->route('admin.categories');
    }

    public function updateCategory(Request $request, $id) {
        $data = $request->validate([
            'title' => 'required|unique:categories,title',
        ]);

        $category = Category::findOrFail($id);
        $category->update($data);
        return redirect()->route('admin.categories');
    }

    public function deleteCategory($id) {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('admin.categories');
    }
}
