<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id','desc')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'badge' => 'nullable|string|max:50',
            'image' => 'nullable|file|image|max:2048',
            'rating' => 'nullable|numeric|min:0|max:5',
            'stock' => 'nullable|integer|min:0'
        ]);

        // Handle image upload to public/images
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = 'fixie-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['image'] = '/images/' . $name;
        }

    // Ensure stock is set
    $data['stock'] = $data['stock'] ?? 0;
    Product::create($data);

        return redirect()->route('admin.products.index')->with('success','Product created');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'badge' => 'nullable|string|max:50',
            'image' => 'nullable|file|image|max:2048',
            'rating' => 'nullable|numeric|min:0|max:5',
            'stock' => 'nullable|integer|min:0'
        ]);

        // Handle new image upload and remove old file if present
        if ($request->hasFile('image')) {
            // delete old file if it exists and is in /images
            if ($product->image && str_starts_with($product->image, '/images')) {
                $old = public_path(ltrim($product->image, '/'));
                if (file_exists($old)) @unlink($old);
            }
            $file = $request->file('image');
            $name = 'fixie-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['image'] = '/images/' . $name;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success','Product updated');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success','Product deleted');
    }
}
