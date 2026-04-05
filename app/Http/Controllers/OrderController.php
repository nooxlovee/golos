<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        $carts = $user->carts()->with('product')->get();
        if ($carts->isEmpty()) {
            return redirect()->back();
        }
        $total = 0;
        foreach ($carts as $cart) {
            $total += $cart->count * $cart->product->price;
        }
        $order = Order::create([
            'user_id' => $user->id,
            'total' => $total,
            'status' => 'В обработке',
        ]);
        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product_id,
                'count' => $cart->count,
                'subtotal' => $cart->count * $cart->product->price,
            ]);
        }
        $user->carts()->delete();
        return redirect()->route('view.orders');
    }
}
