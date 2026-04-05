<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            $cart->count += 1;
            $cart->save();
        }
        else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'count' => 1,
            ]);
        }

        return redirect()->route('view.cart');
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $action = $request->input('action');

        if ($action === 'increase') {
            $cart->count += 1;
            $cart->save();
        }
        elseif ($action === 'decrease') {
            if ($cart->count > 1) {
                $cart->count -= 1;
                $cart->save();
            }
            else {
                $cart->delete();
            }
        }

        return redirect()->back();
    }

    public function remove(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }
        $cart->delete();
        return redirect()->back();
    }
}
