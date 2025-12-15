<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::paginate(12);

        return view('products.index', compact('categories', 'products'));
    }

    public function category($slug)
    {
        $categories = Category::all();
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->paginate(12);

        return view('products.index', compact('categories', 'products', 'category'));
    }

    public function show(Product $product)
    {
        $categories = Category::all(); // para la navbar
        return view('products.show', compact('product', 'categories'));
    }

}

