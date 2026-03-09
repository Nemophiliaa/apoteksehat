<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{   
    public function index(Request $request)
    {
        $categories = Category::all();

        // Default category
        $activeCategory = $request->category ?? 'obat';

        // Cari category berdasarkan slug
        $category = Category::where('slug', $activeCategory)->first();

        $query = Product::with('category');

        if ($category) {
            $query->where('category_id', $category->id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();

        return view('user.katalok', compact(
            'products',
            'categories',
            'activeCategory'
        ));
    }

    public function show(Product $product)
    {
    $product->load('category');

    return view('user.product-detail', compact('product'));
    }
}