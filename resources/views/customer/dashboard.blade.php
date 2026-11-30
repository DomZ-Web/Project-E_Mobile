@extends('layouts.app')

@section('title', 'My Dashboard - E_Mobile Shop')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0 fw-bold">My Orders & Delivery Dashboard</h2>
            <small class="text-muted">Track your payment confirmation, delivery progress, and order history</small>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Continue Shopping</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Top Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Orders</div>
                    <h3 class="fw-bold mb-0">{{ $orders->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Active Deliveries</div>
                    <h3 class="fw-bold text-primary mb-0">{{ $activeOrders->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Completed Deliveries</div>
                    <h3 class="fw-bold text-success mb-0">{{ $completedOrders->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Order History, Payment Status, Delivery Tracking & Location --}}
    @forelse ($orders as $order)
        @php
            $steps = ['Order Placed', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered'];
            $currentStepIndex = array_search($order->delivery_status, $steps);
            $progressPercent = $currentStepIndex !== false ? (($currentStepIndex + 1) / count($steps)) * 100 : 0;
        @endphp

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <span class="fw-bold fs-5">Order #{{ $order->id }}</span>
                    <span class="text-muted small ms-2">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    {{-- Payment Status Badge --}}
                    <span class="badge {{ $order->payment_status === 'Completed' ? 'bg-success' : ($order->payment_status === 'Failed' ? 'bg-danger' : 'bg-warning text-dark') }}">
                        Payment: {{ $order->payment_status }}
                    </span>

                    {{-- Delivery Status Badge --}}
                    <span class="badge {{ $order->delivery_status === 'Delivered' ? 'bg-success' : ($order->delivery_status === 'Cancelled' ? 'bg-danger' : 'bg-info text-dark') }}">
                        Delivery: {{ $order->delivery_status }}
                    </span>
                </div>
            </div>

            <div class="card-body">
                {{-- Delivery Status Progress Bar --}}
                @if ($order->delivery_status !== 'Cancelled')
                    <div class="mb-4">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            @foreach ($steps as $step)
                                <span class="{{ $order->delivery_status === $step ? 'fw-bold text-primary' : '' }}">{{ $step }}</span>
                            @endforeach
                        </div>
                        <progress class="w-100" value="{{ $progressPercent }}" max="100"
                                  aria-label="Delivery progress"></progress>
                    </div>
                @endif

                <div class="row g-4">
                    {{-- Ordered Items --}}
                    <div class="col-md-7">
                        <h6 class="fw-bold mb-2">Order Items</h6>
                        <ul class="list-group list-group-flush border rounded">
                            @foreach ($order->items as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold">{{ $item->product->name ?? 'Product' }}</div>
                                        @if ($item->variant)
                                            <small class="text-muted">{{ $item->variant->color }} — {{ $item->variant->storage }}</small>
                                        @endif
                                        <div class="small text-muted">Qty: {{ $item->quantity }}</div>
                                    </div>
                                    <span class="fw-semibold">${{ number_format((float) ($item->price * $item->quantity), 2) }}</span>
                                </li>
                            @endforeach
                            <li class="list-group-item d-flex justify-content-between bg-light fw-bold">
                                <span>Total Paid / Due</span>
                                <span class="text-primary">${{ number_format((float) $order->total_amount, 2) }}</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Delivery Location --}}
                    <div class="col-md-5">
                        <h6 class="fw-bold mb-2">Delivery Location</h6>
                        <div class="p-3 bg-light rounded border">
                            <p class="mb-1"><strong>Address:</strong> {{ $order->delivery_location ?? 'Not specified' }}</p>
                            <p class="mb-2"><strong>Phone:</strong> {{ $order->phone ?? 'Not specified' }}</p>

                            @if (!in_array($order->delivery_status, ['Out for Delivery', 'Delivered', 'Cancelled']))
                                <form method="POST" action="{{ route('customer.orders.location', $order->id) }}" class="mt-2">
                                    @csrf
                                    @method('PUT')
                                    <label class="form-label small text-muted mb-1">Update Delivery Address</label>
                                    <textarea name="delivery_location" rows="2" class="form-control form-control-sm mb-2" required>{{ $order->delivery_location }}</textarea>
                                    <input type="text" name="phone" class="form-control form-control-sm mb-2" value="{{ $order->phone }}" placeholder="Phone">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Save Location</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <h5 class="text-muted mb-3">You haven't placed any orders yet.</h5>
                <a href="{{ route('home') }}" class="btn btn-primary">Browse Phones</a>
            </div>
        </div>
    @endforelse
</div>
@endsection