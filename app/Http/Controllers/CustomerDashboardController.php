<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends BaseController
{
    public function index()
    {
        $orders = Order::with(['items.product', 'items.variant'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $activeOrders = $orders->where('delivery_status', '!=', 'Delivered');
        $completedOrders = $orders->where('delivery_status', 'Delivered');

        return view('customer.dashboard', compact('orders', 'activeOrders', 'completedOrders'));
    }

    public function updateLocation(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if (in_array($order->delivery_status, ['Out for Delivery', 'Delivered'])) {
            return back()->with('error', 'Delivery location cannot be changed once the order is out for delivery.');
        }

        $data = $request->validate([
            'delivery_location' => 'required|string|max:500',
            'phone' => 'nullable|string|max:30',
        ]);

        $order->update($data);

        return back()->with('success', "Delivery location updated for Order #{$order->id}.");
    }
}