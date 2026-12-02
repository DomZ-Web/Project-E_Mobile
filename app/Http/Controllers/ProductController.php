<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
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
public function index(Request $request)
{
    $brands = ['iPhone', 'Samsung', 'Xiaomi', 'OPPO', 'Vivo'];
    $selectedBrand = $request->query('brand');
    $search = $request->query('search');

// ... your existing query & $products ...

return view('products.home', compact('products', 'brands', 'selectedBrand', 'search'));

    $query = Product::with('variants');

    if ($selectedBrand && $selectedBrand !== 'All') {
        $query->where('brand', $selectedBrand);
    }

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('brand', 'like', "%{$search}%");
        });
    }

    $products = $query->latest()->get();

    return view('home', compact('products', 'brands', 'selectedBrand', 'search'));
}
}