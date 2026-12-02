<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')->latest()->get();
        $newOrders = Order::where('notified', false)->get();
        $newOrdersCount = $newOrders->count();
        $newOrdersIds = $newOrders->pluck('id')->toArray();

        if ($newOrdersCount > 0) {
            Order::where('notified', false)->update(['notified' => true]);
        }

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $totalCustomers = User::where('is_staff', false)->count();
        $totalProfit = $totalSales * 0.35;

        $products = Product::latest()->get();
        $lowStock = Product::where('stock', '<=', 10)->orderBy('stock')->take(4)->get();

        $topProducts = OrderItem::select('product_id', DB::raw('SUM(qty) as sold'))
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->with('product')
            ->take(5)
            ->get();

        $period = $request->query('period', 'month');
        $format = match ($period) {
            'day' => '%d %b',
            'year' => '%Y',
            default => '%b %Y',
        };

        $salesSeries = Order::select(
                DB::raw("DATE_FORMAT(created_at, '{$format}') as label"),
                DB::raw('SUM(total) as value'),
                DB::raw('MIN(created_at) as sort_date')
            )
            ->groupBy('label')
            ->orderBy('sort_date')
            ->get();

        $maxSales = $salesSeries->max('value') ?: 1;

        return view('admin.dashboard', compact(
            'orders', 'totalSales', 'totalOrders', 'totalCustomers', 'totalProfit',
            'newOrdersCount', 'newOrdersIds', 'lowStock', 'topProducts', 'products',
            'salesSeries', 'maxSales', 'period'
        ));
    }

    public function createProduct()
    {
        return view('admin.add_product');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'brand' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('products', 'public')
            : null;

        $product = Product::create([
            'name' => $data['name'],
            'brand' => $data['brand'],
            'price' => $data['price'],
            'stock' => $data['stock'] ?? 0,
            'description' => $data['description'] ?? '',
            'image' => $imagePath,
        ]);

        $colors = $request->input('color', []);
        $storages = $request->input('storage', []);
        foreach ($colors as $idx => $color) {
            if (!empty($color) && !empty($storages[$idx])) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'color' => $color,
                    'storage' => $storages[$idx],
                ]);
            }
        }

        return redirect()->route('admin.dashboard')->with('success', "Product \"{$product->name}\" added successfully!");
    }

    public function products()
    {
        $products = Product::with('variants')->latest()->get();
        return view('admin.products', compact('products'));
    }

    public function updateStock(Request $request, $id)
    {
        $amount = max(0, (int) $request->input('add_stock', 0));
        $product = Product::findOrFail($id);
        if ($amount > 0) {
            $product->increment('stock', $amount);
        }
        return redirect()->route('admin.products')->with('success', "Stock updated for \"{$product->name}\".");
    }

    public function orders()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with(['user', 'items.product', 'items.variant'])->findOrFail($id);
        return view('admin.order_detail', compact('order'));
    }

    public function customers()
    {
        $customers = User::where('is_staff', false)->latest()->get();
        return view('admin.customers', compact('customers'));
    }

    public function lowStock()
    {
        $lowStock = Product::where('stock', '<=', 10)->orderBy('stock')->get();
        return view('admin.low_stock', compact('lowStock'));
    }

    public function manageVariants($id)
    {
        $product = Product::with('variants')->findOrFail($id);
        return view('admin.manage_variants', compact('product'));
    }

    public function storeVariant(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'color' => 'required|string|max:50',
            'storage' => 'required|string|max:50',
            'image' => 'nullable|image|max:4096',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('products/variants', 'public')
            : null;

        ProductVariant::create([
            'product_id' => $product->id,
            'color' => $data['color'],
            'storage' => $data['storage'],
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.variants', $id)->with('success', 'Variant added successfully!');
    }

    public function deleteVariant($id)
    {
        $variant = ProductVariant::findOrFail($id);
        $productId = $variant->product_id;
        $variant->delete();
        return redirect()->route('admin.variants', $productId)->with('success', 'Variant deleted!');
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->variants()->delete();
        $product->delete();

        return redirect()->route('admin.products')->with('success', "Product \"{$product->name}\" removed.");
    }
    public function updateVariant(Request $request, $id)
    {
        $variant = ProductVariant::findOrFail($id);
        $data = $request->validate([
            'color' => 'required|string|max:50',
            'storage' => 'required|string|max:50',
        ]);

        $variant->update($data);

        return redirect()->route('admin.variants', $variant->product_id)->with('success', 'Variant updated!');
    }
  public function updateOrderStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $data = $request->validate([
        'payment_status' => 'required|in:Pending,Completed,Failed',
        'delivery_status' => 'required|in:Order Placed,Confirmed,Preparing,Out for Delivery,Delivered,Cancelled',
    ]);

    $order->payment_status = $data['payment_status'];
    $order->delivery_status = $data['delivery_status'];
    $order->save();

    return back()->with('success', "Order #{$order->id} updated (Payment: {$order->payment_status}, Delivery: {$order->delivery_status}).");
}

public function confirmOrderAndPayment($id)
{
    $order = Order::findOrFail($id);

    $order->payment_status = 'Completed';
    if ($order->delivery_status === 'Order Placed' || empty($order->delivery_status)) {
        $order->delivery_status = 'Confirmed';
    }
    $order->save();

    return back()->with('success', "Order #{$order->id} confirmed and payment marked as Completed.");
}

public function completeDelivery($id)
{
    $order = Order::findOrFail($id);

    $order->payment_status = 'Completed';
    $order->delivery_status = 'Delivered';
    $order->save();

    return back()->with('success', "Order #{$order->id} marked as Delivered and Payment Completed.");
}
}