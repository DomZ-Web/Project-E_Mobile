<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $cartItems = [];
        $grandTotal = 0;

        foreach ($cart as $key => $qty) {
            if (str_starts_with($key, 'variant:')) {
                $variantId = explode(':', $key, 2)[1];
                $variant = ProductVariant::with('product')->find($variantId);
                if ($variant && $variant->product) {
                    $itemTotal = $variant->product->price * $qty;
                    $grandTotal += $itemTotal;
                    $cartItems[] = [
                        'product' => $variant->product,
                        'variant' => $variant,
                        'qty' => $qty,
                        'item_total' => $itemTotal,
                        'key' => $key,
                    ];
                }
            } elseif (str_starts_with($key, 'product:')) {
                $productId = explode(':', $key, 2)[1];
                $product = Product::find($productId);
                if ($product) {
                    $itemTotal = $product->price * $qty;
                    $grandTotal += $itemTotal;
                    $cartItems[] = [
                        'product' => $product,
                        'variant' => null,
                        'qty' => $qty,
                        'item_total' => $itemTotal,
                        'key' => $key,
                    ];
                }
            }
        }

        return view('cart.index', compact('cartItems', 'grandTotal'));
    }

    public function add(Request $request, $productId)
    {
        $cart = session('cart', []);
        $variantId = $request->input('variant_id');
        $key = $variantId ? "variant:{$variantId}" : "product:{$productId}";

        $cart[$key] = ($cart[$key] ?? 0) + 1;
        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function remove($key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Product removed from cart!');
    }
    public function checkout(Request $request)
    {
        $request->validate([
    'delivery_location' => 'required|string|max:500',
    'phone' => 'required|string|max:30',
]);

$total = 0;
foreach (session('cart', []) as $key => $qty) {
    if (str_starts_with($key, 'variant:')) {
        $variantId = explode(':', $key, 2)[1];
        $variant = ProductVariant::with('product')->find($variantId);
        if ($variant && $variant->product) {
            $total += $variant->product->price * $qty;
        }
    } elseif (str_starts_with($key, 'product:')) {
        $productId = explode(':', $key, 2)[1];
        $product = Product::find($productId);
        if ($product) {
            $total += $product->price * $qty;
        }
    }
}

$order = Order::create([
    'user_id' => Auth::id(),
    'total_amount' => $total,
    'payment_status' => 'Pending',
    'delivery_status' => 'Order Placed',
    'delivery_location' => $request->delivery_location,
    'phone' => $request->phone,
]);
    }
}