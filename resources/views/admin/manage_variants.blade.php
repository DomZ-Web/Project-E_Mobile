@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Manage Variants</h2>
            <small class="text-muted">{{ $product->name }} — Base Price: ${{ number_format((float) $product->price, 2) }}</small>
        </div>
        <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary btn-sm">Back to Stock</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add New Variant --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header fw-bold">Add Variant</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.variants.store', $product->id) }}" enctype="multipart/form-data" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label small">Color</label>
                    <input type="text" name="color" class="form-control" placeholder="e.g. Black Titanium" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Storage</label>
                    <input type="text" name="storage" class="form-control" placeholder="e.g. 256GB" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Variant Image (Optional)</label>
                    <input type="file" name="image" accept="image/*" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit / Delete Existing Variants --}}
    <div class="card shadow-sm border-0">
        <div class="card-header fw-bold">Existing Variants ({{ $product->variants->count() }})</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Color</th>
                        <th>Storage</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($product->variants as $variant)
                        <tr>
                            <td colspan="2">
                                <form id="edit-variant-{{ $variant->id }}" method="POST" action="{{ route('admin.variants.update', $variant->id) }}" class="row g-2">
                                    @csrf
                                    @method('PUT')
                                    <div class="col-md-6">
                                        <input type="text" name="color" value="{{ $variant->color }}" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="storage" value="{{ $variant->storage }}" class="form-control form-control-sm" required>
                                    </div>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="submit" form="edit-variant-{{ $variant->id }}" class="btn btn-sm btn-success">Save</button>
                                <form method="POST" action="{{ route('admin.variants.delete', $variant->id) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this variant?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">No variants added for this product yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection