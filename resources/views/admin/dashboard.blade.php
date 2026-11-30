@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Admin Dashboard</h2>
    </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Back to Store</a>
                <a href="{{ route('admin.products') }}" class="btn btn-outline-primary btn-sm">Manage Stock</a>
            </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Total Sales</div>
                    <h4 class="mb-0">${{ number_format((float) ($totalSales ?? 0), 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Estimated Profit (35%)</div>
                    <h4 class="mb-0">${{ number_format((float) ($totalProfit ?? 0), 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Total Orders</div>
                    <h4 class="mb-0">{{ $totalOrders ?? 0 }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Customers</div>
                    <h4 class="mb-0">{{ $totalCustomers ?? 0 }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Sales Analytics --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Sales Analytics</span>
            <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.dashboard', ['period' => 'day']) }}" class="btn btn-outline-secondary {{ ($period ?? 'month') === 'day' ? 'active' : '' }}">Day</a>
                <a href="{{ route('admin.dashboard', ['period' => 'month']) }}" class="btn btn-outline-secondary {{ ($period ?? 'month') === 'month' ? 'active' : '' }}">Month</a>
                <a href="{{ route('admin.dashboard', ['period' => 'year']) }}" class="btn btn-outline-secondary {{ ($period ?? 'month') === 'year' ? 'active' : '' }}">Year</a>
            </div>
        </div>
        <div class="card-body">
            @if (!empty($salesSeries) && count($salesSeries) > 0)
                @foreach ($salesSeries as $point)
                    @php
                        $val = (float) ($point->value ?? 0);
                        $pct = ($maxSales ?? 1) > 0 ? ($val / $maxSales) * 100 : 0;
                    @endphp
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small">
                            <span>{{ $point->label }}</span>
                            <span>${{ number_format($val, 2) }}</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar" role="progressbar" aria-valuenow="{{ number_format($pct, 2, '.', '') }}" aria-valuemin="0" aria-valuemax="100"
                                @style(['width: ' . number_format(min(100, max(0, $pct)), 2, '.', '') . '%'])></div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-muted mb-0">No sales data available yet.</p>
            @endif
        </div>
    </div>

    {{-- Low Stock & Top Products --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-bold">Low Stock (≤ 10)</div>
                <div class="card-body">
                    @if (!empty($lowStock) && count($lowStock) > 0)
                        <ul class="list-group list-group-flush">
                            @foreach ($lowStock as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>{{ $item->name }}</span>
                                    <span class="badge bg-warning text-dark">{{ $item->stock }} left</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">No low-stock products.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-bold">Top Selling Products</div>
                <div class="card-body">
                    @if (!empty($topProducts) && count($topProducts) > 0)
                        <ul class="list-group list-group-flush">
                            @foreach ($topProducts as $row)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>{{ $row->product->name ?? 'Product #' . $row->product_id }}</span>
                                    <span class="badge bg-primary">{{ $row->sold }} sold</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">No product sales recorded yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="card">
        <div class="card-header fw-bold">Recent Orders</div>
        <div class="card-body">
            @if (!empty($orders) && count($orders) > 0)
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders->take(10) as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->user->username ?? ($order->user->email ?? 'Guest') }}</td>
                                    <td>${{ number_format((float) ($order->total ?? 0), 2) }}</td>
                                    <td>{{ optional($order->created_at)->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No orders placed yet.</p>
            @endif
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Customer Orders & Delivery Control</span>
        <span class="badge bg-dark">{{ $orders->count() }} Orders</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order</th>
                    <th>Customer & Location</th>
                    <th>Total</th>
                    <th>Payment & Delivery Status</th>
                    <th class="text-end">Quick Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold">#{{ $order->id }}</div>
                            <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small>
                        </td>
                        <td style="max-width: 260px;">
                            <div class="fw-semibold">{{ $order->user->username ?? 'Guest' }}</div>
                            <div class="small text-muted">{{ $order->delivery_location ?? 'No location provided' }}</div>
                            @if ($order->phone)
                                <div class="small text-muted">Tel: {{ $order->phone }}</div>
                            @endif
                        </td>
                        <td class="fw-semibold">${{ number_format((float) $order->total_amount, 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="d-flex flex-wrap gap-1 align-items-center">
                                @csrf
                                @method('PUT')
                                <select name="payment_status" class="form-select form-select-sm" style="width: 130px;">
                                    @foreach (['Pending', 'Completed', 'Failed'] as $pStatus)
                                        <option value="{{ $pStatus }}" {{ $order->payment_status === $pStatus ? 'selected' : '' }}>
                                            Pay: {{ $pStatus }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="delivery_status" class="form-select form-select-sm" style="width: 165px;">
                                    @foreach (['Order Placed', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'] as $dStatus)
                                        <option value="{{ $dStatus }}" {{ $order->delivery_status === $dStatus ? 'selected' : '' }}>
                                            {{ $dStatus }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($order->payment_status !== 'Completed')
                                <form method="POST" action="{{ route('admin.orders.confirm_payment', $order->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Confirm Payment</button>
                                </form>
                            @endif

                            @if ($order->delivery_status !== 'Delivered')
                                <form method="POST" action="{{ route('admin.orders.complete_delivery', $order->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Complete Delivery</button>
                                </form>
                            @else
                                <span class="badge bg-success">Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

