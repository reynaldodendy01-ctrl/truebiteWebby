<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('menu', compact('products'));
    }

    public function show(Product $product)
    {
        return view('menu-detail', compact('product'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->generateUniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        unset($data['image']);

        Product::create($data);

        return redirect('/menu');
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);

        if ($request->hasFile('image')) {
            $old = $product->image_path;
            $data['image_path'] = $request->file('image')->store('products', 'public');
            if ($old && str_starts_with($old, 'products/')) {
                Storage::disk('public')->delete($old);
            }
        }
        unset($data['image']);

        $product->update($data);

        return redirect('/menu');
    }

    public function destroy(Product $product)
    {
        if ($product->image_path && str_starts_with($product->image_path, 'products/')) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect('/menu');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'protein_grams' => 'required|integer|min:0',
            'calories' => 'required|integer|min:0',
            'flavor_name' => 'nullable|string|max:255',
            'dietary_label' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'shopee_url' => 'nullable|url|max:500',
            'description' => 'required|string',
        ];

        if ($product) {
            $rules['slug'] = 'required|string|max:255|unique:products,slug,' . $product->id;
        }

        return $request->validate($rules);
    }

    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name) ?: 'product';
        $slug = $baseSlug;
        $counter = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
