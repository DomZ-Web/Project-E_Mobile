<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    public function home(Request $request)
    {
        $selectedBrand = $request->query('brand');
        $search = $request->query('search');

        $query = Product::with('variants');

        if (($selectedBrand ?? '') !== '' && $selectedBrand !== 'All') {
            $query->where('brand', $selectedBrand);
        }

        if (($search ?? '') !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->latest()->get();

        return view('products.home', compact('products', 'selectedBrand', 'search'));
    }

    public function detail($id)
    {
        $product = Product::with('variants')->findOrFail($id);
        $similarProducts = Product::where('id', '!=', $id)->inRandomOrder()->take(4)->get();
        return view('products.detail', compact('product', 'similarProducts'));
    }
public function index(Request $request)
{
    $selectedBrand = $request->query('brand');
    $search = $request->query('search');

    $query = Product::with('variants');

    if (!empty($selectedBrand) && $selectedBrand !== 'All') {
        $query->where('brand', $selectedBrand);
    }

    if (!empty($search)) {
        $query->where('name', 'like', "%{$search}%");
    }

    $products = $query->latest()->get();

    return view('products.home', compact('products', 'selectedBrand', 'search'));
}

public function byBrand(Request $request, string $brand)
{
        $brandConfigs = [
            'iPhone' => [
                'title' => 'Apple iPhone Pro Lineup',
                'tagline' => 'Titanium Design, Pro Camera System & Apple Intelligence',
                'banner' => 'image/banners/iphone-banner.jpg',
            ],
            'Samsung' => [
                'title' => 'Samsung Galaxy Flagships',
                'tagline' => 'Galaxy S Ultra, Foldable Z Series & Galaxy AI',
                'banner' => 'image/banners/samsung-banner.jpg',
            ],
            'Vivo' => [
                'title' => 'Vivo X Flagship Series',
                'tagline' => 'Co-engineered with ZEISS Imaging & BlueVolt Power',
                'banner' => 'image/banners/vivo-banner.jpg',
            ],
            'OPPO' => [
                'title' => 'OPPO Find Flagship Series',
                'tagline' => 'Hasselblad Master Camera & SUPERVOOC Fast Charging',
                'banner' => 'image/banners/oppo-banner.jpg',
            ],
            'Google Pixel' => [
                'title' => 'Google Pixel Pro Series',
                'tagline' => 'Powered by Google Tensor & Gemini Intelligence',
                'banner' => 'image/banners/googlepixel-banner.jpg',
            ],
            'Xiaomi' => [
                'title' => 'Xiaomi Flagship Series',
                'tagline' => 'Leica Summilux Optics & HyperOS Performance',
                'banner' => 'image/banners/xiaomi-banner.jpg',
            ],
        ];

    abort_unless(isset($brandConfigs[$brand]), 404);

    $brands = array_keys($brandConfigs);
    $config = $brandConfigs[$brand];
    $search = $request->query('search');

    $query = Product::with('variants')->where('brand', $brand);

    if ($search) {
        $query->where('name', 'like', "%{$search}%");
    }

    $products = $query->latest()->get();

    return view('products.brand', compact('brand', 'brands', 'config', 'products', 'search'));
}
}