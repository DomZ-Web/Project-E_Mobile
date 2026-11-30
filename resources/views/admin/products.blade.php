@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Stock Management</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Dashboard</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Variants</th>
                        <th>Current Stock</th>
                        <th>Restock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>#{{ $product->id }}</td>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td>${{ number_format((float) $product->price, 2) }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $product->variants->count() }} variants</span>
                            </td>
                            <td>
                                <span class="badge {{ $product->stock <= 10 ? 'bg-warning text-dark' : 'bg-success' }}">
                                    {{ $product->stock }} in stock
                                </span>
                            </td>
                            <td style="max-width: 190px;">
                                <form method="POST" action="{{ route('admin.products.stock', $product->id) }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="number" name="add_stock" min="1" value="1" class="form-control form-control-sm" style="width: 75px;">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">+ Add</button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.variants', $product->id) }}" class="btn btn-sm btn-outline-dark">
                                    Variants
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" class="d-inline"
                                      onsubmit="return confirm('Remove {{ addslashes($product->name) }} and all its variants?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection