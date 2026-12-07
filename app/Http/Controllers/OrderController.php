<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{
    private function buildCartData(): array
    {
        $cart = session('cart', []);
        $items = [];
        $grandTotal = 0;

        foreach ($cart as $key => $qty) {
            if (str_starts_with($key, 'variant:')) {
                $variant = ProductVariant::with('product')->find(explode(':', $key, 2)[1]);
                if ($variant && $variant->product) {
                    $total = $variant->product->price * $qty;
                    $grandTotal += $total;
                    $items[] = ['product' => $variant->product, 'variant' => $variant, 'qty' => $qty, 'item_total' => $total];
                }
            } elseif (str_starts_with($key, 'product:')) {
                $product = Product::find(explode(':', $key, 2)[1]);
                if ($product) {
                    $total = $product->price * $qty;
                    $grandTotal += $total;
                    $items[] = ['product' => $product, 'variant' => null, 'qty' => $qty, 'item_total' => $total];
                }
            }
        }
        return [$items, $grandTotal];
    }

    public function checkoutForm()
    {
        [$cartItems, $grandTotal] = $this->buildCartData();
        if (empty($cartItems)) {
            return redirect()->route('cart.index');
        }
        return view('orders.payment', compact('cartItems', 'grandTotal'));
    }

    public function processCheckout(Request $request)
    {
        [$cartItems, $grandTotal] = $this->buildCartData();
        if (empty($cartItems)) {
            return redirect()->route('cart.index');
        }

        $validated = $request->validate([
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        foreach ($cartItems as $item) {
            if ($item['product']->stock < $item['qty']) {
                return redirect()->route('cart.index')
                    ->with('error', "Insufficient stock for {$item['product']->name}. Available: {$item['product']->stock}");
            }
        }

        $order = DB::transaction(function () use ($request, $cartItems, $grandTotal) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $grandTotal,
                'status' => 'paid',
                'notified' => false,
                'full_name' => trim($request->input('first_name') . ' ' . $request->input('last_name')),
                'phone' => $request->input('phone', ''),
                'address' => $request->input('address', ''),
                'city' => $request->input('city', ''),
            ]);

            foreach ($cartItems as $item) {
            $fullName = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'total' => $grandTotal,
                    'status' => 'paid',
                    'notified' => false,
                    'full_name' => $fullName !== '' ? $fullName : null,
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'city' => $validated['city'] ?? null,
                ]);
                $item['product']->decrement('stock', $item['qty']);
            }

            return $order;
        });

        session()->forget('cart');
        $order->load('items.product', 'items.variant');

        return view('orders.success', compact('order'));
    }
}