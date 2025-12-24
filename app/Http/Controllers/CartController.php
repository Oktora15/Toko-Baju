<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carts = auth()->user()->carts()->with('product.umkm')->get();
        return view('cart.index', compact('carts'));
    }

    public function store(\Illuminate\Http\Request $request, \App\Models\Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1'
        ]);

        $qty = $request->input('quantity', 1);

        if ($product->stock < $qty) {
            return back()->with('error', 'Insufficient stock.');
        }

        $cart = auth()->user()->carts()->where('product_id', $product->id)->first();

        if ($cart) {
            $cart->update(['quantity' => $cart->quantity + $qty]);
        } else {
            auth()->user()->carts()->create([
                'product_id' => $product->id,
                'quantity' => $qty
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }
    
    public function update(\Illuminate\Http\Request $request, \App\Models\Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);
        
        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $cart->update(['quantity' => $request->quantity]);
        
        return back()->with('success', 'Cart updated.');
    }

    public function destroy(\App\Models\Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);
        
        $cart->delete();
        
        return back()->with('success', 'Item removed.');
    }


}
