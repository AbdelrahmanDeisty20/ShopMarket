<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $productsAll = Product::all();

        return view('web.shop', compact('categories', 'productsAll'));
    }
    public function productDetails(Request $request, $id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('web.product', compact('product'));
    }
    public function addCart(Request $request, $productId)
    {
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        $product = $cart->products()->where('product_id', $productId)->first();

        if ($product) {
            // لو المنتج موجود نزود الكمية
            $cart->products()->updateExistingPivot($productId, [
                'quantity' => $product->pivot->quantity + 1,
                'subTotal' => ($product->pivot->quantity + 1) * $product->price
            ]);
        } else {
            // منتج جديد
            $cart->products()->attach($productId, [
                'quantity' => 1,
                'subTotal' => \App\Models\Product::find($productId)->price
            ]);
        }

        return redirect()->back();
    }
}
