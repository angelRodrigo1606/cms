<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::ordered()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0|max:999999.99',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'featured' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['featured'] = $request->boolean('featured');
        $validated['sort_order'] = $request->input('sort_order', 0);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->hashName();
            $request->file('image')->storeAs('products', $validated['image'], 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('status', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0|max:999999.99',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'featured' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['featured'] = $request->boolean('featured');
        $validated['sort_order'] = $request->input('sort_order', 0);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete('products/'.$product->image);
            }
            $validated['image'] = $request->file('image')->hashName();
            $request->file('image')->storeAs('products', $validated['image'], 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete('products/'.$product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Producto eliminado correctamente.');
    }
}
