<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $umkm = auth()->user()->umkm;
        if (!$umkm) {
            return redirect()->route('umkm.create')->with('error', 'Please register your UMKM first.');
        }

        $products = $umkm->products()->with(['categories', 'images'])->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $umkm = auth()->user()->umkm;
        if (!$umkm) {
            return redirect()->route('umkm.create');
        }
        $categories = \App\Models\Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $umkm = auth()->user()->umkm;
        
        $request->validate([
            'products' => 'required|array|min:1',
            'products.*.name' => 'required|string|max:255',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.stock' => 'required|integer|min:0',
            'products.*.description' => 'required|string',
            'products.*.categories' => 'required|array',
            'products.*.categories.*' => 'exists:categories,id',
            'products.*.image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        foreach ($request->products as $index => $productData) {
            $product = $umkm->products()->create([
                'name' => $productData['name'],
                'slug' => \Illuminate\Support\Str::slug($productData['name'] . '-' . rand(1000,9999)),
                'price' => $productData['price'],
                'stock' => $productData['stock'],
                'description' => $productData['description'],
            ]);

            if (isset($productData['categories'])) {
                $product->categories()->attach($productData['categories']);
            }

            // Handle Image - File input in array structure needs specific retrieval
            // $request->file('products') returns array of files keyed by index
            if ($request->hasFile("products.{$index}.image")) {
                $path = $request->file("products.{$index}.image")->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', count($request->products) . ' Products created successfully.');
    }

    public function edit(\App\Models\Product $product)
    {
        if ($product->umkm_id !== auth()->user()->umkm?->id) {
            abort(403);
        }
        $categories = \App\Models\Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, \App\Models\Product $product)
    {
        if ($product->umkm_id !== auth()->user()->umkm?->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'categories' => 'required|array',
             'categories.*' => 'exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product->update([
            'name' => $request->name,
            // 'slug' we keep unchanged or update if name changed? Let's keep it simple.
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
        ]);

        $product->categories()->sync($request->categories);

        if ($request->hasFile('image')) {
            // Delete old image?
            // $oldImage = $product->images()->first();
            // if ($oldImage) Storage::disk('public')->delete($oldImage->image_path);
            
            $path = $request->file('image')->store('products', 'public');
            // Assuming 1 image for now as per simple CRUD, or add to collection?
            // Prompt says "Upload Foto Produk... satu atau lebih". Let's Replace the first one or add new?
            // "Validasi tipe".
            // Implementation: Simple, replace existing or create new.
            // Let's just create new entry for now, or replace if we treat single image for thumbnail in list.
            // I'll wipe old images to keep it simple 1-1 relationship in UI for now, or append.
            // I'll append but UI might only show one.
            $product->images()->create(['image_path' => $path]);
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(\App\Models\Product $product)
    {
        if ($product->umkm_id !== auth()->user()->umkm?->id) {
             abort(403);
        }
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }
}
