@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Shopping Cart</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Continue Shopping</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (!empty($cartItems) && count($cartItems) > 0)
        <div class="card shadow-sm border-0 mb-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Variant</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cartItems as $row)
                            @php
                                $product = $row['product'];
                                $variant = $row['variant'];
                                $qty = $row['qty'];
                                $itemTotal = $row['item_total'];
                                $key = $row['key'];
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $product->name }}</td>
                                <td>
                                    @if ($variant)
                                        {{ $variant->color }} - {{ $variant->storage }}
                                    @else
                                        <span class="text-muted">Standard</span>
                                    @endif
                                </td>
                                <td>${{ number_format((float) $product->price, 2) }}</td>
                                <td>{{ $qty }}</td>
                                <td>${{ number_format((float) $itemTotal, 2) }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('cart.remove', $key) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Total: ${{ number_format((float) ($grandTotal ?? 0), 2) }}</h4>
            <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg">Proceed to Checkout</a>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <p class="text-muted mb-3">Your cart is empty.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Browse iPhones</a>
            </div>
        </div>
    @endif
</div>
@endsection