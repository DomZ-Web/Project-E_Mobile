@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 720px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="text-success mb-2">Order Confirmed!</h2>
                <p class="text-muted mb-0">
                    Thank you for shopping at <strong>E_MOBILE SHOP</strong>.
                    @if (!empty($order))
                        Order <strong>#{{ $order->id }}</strong> has been recorded.
                    @endif
                </p>
            </div>

            @if (!empty($order))
                <hr>
                <div class="mb-3 small text-muted">
                    <div><strong>Status:</strong> {{ $order->status ?? 'Confirmed / Paid' }}</div>
                    <div><strong>Date:</strong> {{ optional($order->created_at)->format('Y-m-d H:i') }}</div>
                </div>

                @if (!empty($order->items) && count($order->items) > 0)
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Variant</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    @php
                                        $qty = (int) ($item->qty ?? $item->quantity ?? 1);
                                        $price = (float) ($item->price ?? ($item->product->price ?? 0));
                                    @endphp
                                    <tr>
                                        <td>{{ $item->product->name ?? 'Product #' . $item->product_id }}</td>
                                        <td>
                                            @if (!empty($item->variant))
                                                {{ $item->variant->color }} - {{ $item->variant->storage }}
                                            @else
                                                <span class="text-muted">Standard</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $qty }}</td>
                                        <td class="text-end">${{ number_format($price * $qty, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <span class="fw-bold">Total</span>
                    <span class="fs-5 fw-bold">${{ number_format((float) ($order->total ?? 0), 2) }}</span>
                </div>
            @endif

            <div class="d-flex justify-content-center gap-2 mt-4">
                <a href="{{ route('home') }}" class="btn btn-primary">Continue Shopping</a>
                @if (auth()->check() && auth()->user()->is_staff)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">View Admin Dashboard</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection