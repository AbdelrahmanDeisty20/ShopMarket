<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())->with('products')->first();

        $cartProducts = $cart ? $cart->products : collect();

        $subtotal = $cartProducts->sum(fn($p) => $p->pivot->quantity * $p->price);

        return view('web.cart', compact('cartProducts', 'subtotal'));
    }

    public function updateQuantity(Request $request, $productId)
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $product = $cart->products()->find($productId);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        // تحديث الكمية والمجموع الجزئي
        $cart->products()->updateExistingPivot($productId, [
            'quantity' => $request->quantity,
            'subTotal' => $request->quantity * $product->price,
        ]);

        // إعادة الحساب
        $subtotal = $cart->products->sum(fn($p) => $p->pivot->quantity * $p->price);
        $shipping = 10;

        return response()->json([
            'subtotal' => number_format($subtotal, 2),
            'total' => number_format($subtotal + $shipping, 2),
        ]);
    }

    public function removeProduct($productId)
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $cart->products()->detach($productId);

        // إعادة الحساب
        $subtotal = $cart->products->sum(fn($p) => $p->pivot->quantity * $p->price);
        $shipping = 10;

        return response()->json([
            'subtotal' => number_format($subtotal, 2),
            'total' => number_format($subtotal + $shipping, 2),
        ]);
    }
}
