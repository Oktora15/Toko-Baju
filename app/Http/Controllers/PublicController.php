<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $categories = \App\Models\Category::all();
        $query = \App\Models\Product::with(['umkm', 'categories', 'images'])->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhereHas('umkm', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('categories', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }


        if ($request->has('category') && $request->category != 'null') {
             $query->whereHas('categories', function($q) use ($request) {
                 $q->where('slug', $request->category);
             });
        }

        $products = $query->paginate(12);

        return view('welcome', compact('products', 'categories'));
    }
    public function show(\App\Models\Product $product)
    {
        $product->load(['umkm', 'categories', 'images']);
        return view('product-detail', compact('product'));
    }
}
