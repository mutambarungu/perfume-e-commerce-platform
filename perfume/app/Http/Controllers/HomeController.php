<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();

        // Count stats
        $productsCount = $user->products()->count();
        $ordersCount = $user->orders()->count();
        $cartCount = $user->cartItems()->count();

        // Featured products (latest 8)
        $featuredProducts = Product::latest()->take(8)->get();

        return view('home', compact('productsCount', 'ordersCount', 'cartCount', 'featuredProducts'));
    }
}
