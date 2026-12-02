@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 760px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Add Product</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror" placeholder="e.g. iPhone 17 Pro Max" required>
                </div>

                   <div class="mb-3">
                        <label for="brand" class="form-label">Brand Category</label>
                        <select name="brand" id="brand" class="form-select" required>
                            <option value="iPhone" {{ old('brand') === 'iPhone' ? 'selected' : '' }}>iPhone (Apple)</option>
                            <option value="Samsung" {{ old('brand') === 'Samsung' ? 'selected' : '' }}>Samsung</option>
                            <option value="Vivo" {{ old('brand') === 'Vivo' ? 'selected' : '' }}>Vivo</option>
                            <option value="OPPO" {{ old('brand') === 'OPPO' ? 'selected' : '' }}>OPPO</option>
                            <option value="Google Pixel" {{ old('brand') === 'Google Pixel' ? 'selected' : '' }}>Google Pixel</option>
                            <option value="Xiaomi" {{ old('brand') === 'Xiaomi' ? 'selected' : '' }}>Xiaomi</option>
                            <option value="Other" {{ old('brand') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label">Price (USD)</label>
                        <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price') }}"
                               class="form-control @error('price') is-invalid @enderror" required>
                    </div>
                    <div class="col-md-6">
                        <label for="stock" class="form-label">Initial Stock</label>
                        <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', 0) }}"
                               class="form-control @error('stock') is-invalid @enderror">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Product Image</label>
                    <input id="image" type="file" name="image" accept="image/*"
                           class="form-control @error('image') is-invalid @enderror">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                </div>

                <hr class="my-4">
                <h5 class="mb-3">Optional Initial Variant</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="color_0" class="form-label">Color</label>
                        <input id="color_0" type="text" name="color[]" value="{{ old('color.0') }}"
                               class="form-control" placeholder="e.g. Desert Titanium">
                    </div>
                    <div class="col-md-6">
                        <label for="storage_0" class="form-label">Storage</label>
                        <input id="storage_0" type="text" name="storage[]" value="{{ old('storage.0') }}"
                               class="form-control" placeholder="e.g. 256GB">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save Product</button>
            </form>
        </div>
    </div>
</div>
@endsection