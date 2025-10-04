<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Display a paginated list of products.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        $cartItems = $this->getCartItems();

        return view('products.index', compact('products', 'cartItems'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $cartItems = $this->getCartItems();

        return view('products.create', compact('cartItems'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category'    => 'required|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:5120', // max 5MB
        ], [
            'image.max' => 'The image size is too large. Maximum allowed size is 5MB.',
            'image.mimes' => 'Only JPG, JPEG, or PNG images are allowed.'
        ]);
    
        // save image
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
    
        Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'category'    => $request->category,
            'image'       => $imageName,
            'user_id'     => auth()->id()
        ]);
    
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }
    

    /**
     * Display a single product.
     */
    public function show(Product $product)
    {
        $cartItems = $this->getCartItems();

        return view('products.show', compact('product', 'cartItems'));
    }

    /**
     * Show the form for editing a product.
     */
    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $cartItems = $this->getCartItems();

        return view('products.edit', compact('product', 'cartItems'));
    }

    /**
     * Update a product in storage.
     */
    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category'    => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $product->name        = $request->name;
        $product->description = $request->description;
        $product->price       = $request->price;
        $product->stock       = $request->stock;
        $product->category    = $request->category;

        if ($request->hasFile('image')) {
            // delete old image
            $oldImage = public_path('images/'.$product->image);
            if (File::exists($oldImage)) {
                File::delete($oldImage);
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $product->image = $imageName;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // delete image
        $oldImage = public_path('images/'.$product->image);
        if (File::exists($oldImage)) {
            File::delete($oldImage);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Helper method to get cart items for current user.
     */
    protected function getCartItems()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())->get();
        }
        return collect(); // return empty collection if not logged in
    }
}
