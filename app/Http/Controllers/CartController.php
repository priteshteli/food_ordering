<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        Cart::create([
            'product_id' => $request->product_id,
            'quantity' => 1
        ]);

        return back();
    }

    public function viewCart()
    {
        $cartItems = Cart::with('product')->get();
        return view('cart.index', compact('cartItems'));
    }
}