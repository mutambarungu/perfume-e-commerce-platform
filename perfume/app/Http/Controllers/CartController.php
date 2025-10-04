<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart; // make sure this is imported
use App\Models\Product;

class CartController extends Controller
{
    public function index() {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request) {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        Cart::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $product->id],
            ['quantity' => $request->quantity ?? 1]
        );

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function destroy(Cart $cart) {
        if($cart->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }
        $cart->delete();
        return redirect()->back()->with('success', 'Item removed from cart.');
    }
}
