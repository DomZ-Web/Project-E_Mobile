@extends('layouts.app')

@section('title', $config['title'] . ' - E_Mobile Shop')

@section('content')
{{-- Brand Hero Banner --}}
<div class="bg-black text-white position-relative overflow-hidden">
    <img src="{{ asset($config['banner']) }}"
         class="w-100 opacity-75"
         style="max-height: 380px; object-fit: cover;"
         alt="{{ $brand }}">
    <div class="position-absolute top-50 start-50 translate-middle text-center px-3 w-100" style="text-shadow: 0 2px 12px rgba(0,0,0,0.85);">
        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2 fw-bold">{{ $brand }} Official Lineup</span>
        <h1 class="display-5 fw-bold mb-1">{{ $config['title'] }}</h1>
        <p class="lead mb-0">{{ $config['tagline'] }}</p>
    </div>
</div>

<div class="container py-4">
    {{-- Brand Switcher Pills + Search Model --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-pill px-3">All Brands</a>
            @foreach ($brands as $b)
                <a href="{{ route('products.brand', $b) }}"
                   class="btn rounded-pill px-3 {{ $brand === $b ? 'btn-dark fw-bold' : 'btn-outline-dark' }}">
                    {{ $b }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('products.brand', $brand) }}" class="d-flex gap-2" style="min-width: 280px;">
            <input type="text"
                   name="search"
                   value="{{ $search ?? '' }}"
                   class="form-control rounded-pill"
                   placeholder="Search {{ $brand }} models...">
            <button type="submit" class="btn btn-dark rounded-pill px-4">Search</button>
            @if (!empty($search))
                <a href="{{ route('products.brand', $brand) }}" class="btn btn-outline-secondary rounded-pill">Reset</a>
            @endif
        </form>
    </div>

    {{-- Brand Flagship Product Grid --}}
    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none">
                        <img src="{{ Str::startsWith($product->image, 'image/') ? asset($product->image) : asset('storage/' . $product->image) }}"
                            class="card-img-top bg-light"
                            style="height: 240px; object-fit: contain; padding: 15px;"
                            alt="{{ $product->name }}">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-secondary-subtle text-dark rounded-pill">{{ $product->brand }}</span>
                            <small class="text-muted">
                                {{ $product->variants->count() }} {{ Str::plural('variant', $product->variants->count()) }}
                            </small>
                        </div>

                        <h5 class="card-title fw-bold mb-1">
                            <a href="{{ route('product.detail', $product->id) }}" class="text-dark text-decoration-none">
                                {{ $product->name }}
                            </a>
                        </h5>

                        <p class="text-muted small mb-3">{{ Str::limit($product->description, 95) }}</p>

                        {{-- Available Color/Storage Preview --}}
                        @if ($product->variants->isNotEmpty())
                            <div class="mb-3 d-flex flex-wrap gap-1">
                                @foreach ($product->variants->take(3) as $variant)
                                    <span class="badge border text-dark fw-normal bg-light">
                                        {{ $variant->color }} · {{ $variant->storage }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">Starting at</div>
                                <span class="fs-5 fw-bold text-primary">${{ number_format((float) $product->price, 2) }}</span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                                    Details
                                </a>

                                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold">
                                        + Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm text-center py-5">
                    <div class="card-body">
                        <h5 class="text-muted mb-2">No {{ $brand }} models found{{ $search ? " matching \"{$search}\"" : '' }}.</h5>
                        <a href="{{ route('products.brand', $brand) }}" class="btn btn-dark rounded-pill px-4">Show All {{ $brand }}</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection