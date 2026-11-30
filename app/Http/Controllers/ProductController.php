<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    public function home()
    {
        $products = Product::with('variants')->latest()->get();
        return view('products.home', compact('products'));
    }

    public function detail($id)
    {
        $product = Product::with('variants')->findOrFail($id);
        $similarProducts = Product::where('id', '!=', $id)->inRandomOrder()->take(4)->get();
        return view('products.detail', compact('product', 'similarProducts'));
    }
}