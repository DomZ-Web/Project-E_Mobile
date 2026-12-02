@extends('layouts.app')

@section('content')
{{-- 1. Auto-Sliding Hero Banner (Slides every 5000ms = 5 seconds) --}}
<div id="heroPhoneCarousel" class="carousel slide carousel-fade bg-black" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide-to="3"></button>
        <button type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide-to="4"></button>
        <button type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide-to="5"></button>
    </div>
    <div class="carousel-inner">
        {{-- Slide 1: iPhone --}}
        <div class="carousel-item active">
            <a href="{{ route('home', ['brand' => 'iPhone']) }}#catalog">
                <img src="{{ asset('image/banners/iphone-banner.jpg') }}"
                    class="d-block w-100"
                    style="max-height: 540px; object-fit: cover;"
                    alt="iPhone 18 Pro">
            </a>
        </div>

        {{-- Slide 2: Samsung --}}
        <div class="carousel-item">
            <a href="{{ route('home', ['brand' => 'Samsung']) }}#catalog">
                <img src="{{ asset('image/banners/samsung-banner.jpg') }}"
                    class="d-block w-100"
                    style="max-height: 540px; object-fit: cover;"
                    alt="Samsung Galaxy Flagship">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 px-4 py-2">
                    <h3 class="fw-bold mb-0">Samsung Galaxy Series</h3>
                    <p class="mb-0 small">Explore Ultra & Foldable models</p>
                </div>
            </a>
        </div>

        {{-- Slide 3: Xiaomi --}}
        <div class="carousel-item">
            <a href="{{ route('home', ['brand' => 'Xiaomi']) }}#catalog">
                <img src="{{ asset('image/banners/xiaomi-banner.jpg') }}"
                    class="d-block w-100"
                    style="max-height: 540px; object-fit: cover;"
                    alt="Xiaomi Flagship">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 px-4 py-2">
                    <h3 class="fw-bold mb-0">Xiaomi Flagship Series</h3>
                    <p class="mb-0 small">Pro-grade Leica optics & performance</p>
                </div>
            </a>
        </div>

        {{-- Slide 4: Google Pixel --}}
        <div class="carousel-item">
            <a href="{{ route('home', ['brand' => 'Google']) }}#catalog">
                <img src="{{ asset('image/banners/googlepixel-banner.jpg') }}"
                    class="d-block w-100"
                    style="max-height: 540px; object-fit: cover;"
                    alt="Google Pixel">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 px-4 py-2">
                    <h3 class="fw-bold mb-0">Google Pixel Series</h3>
                    <p class="mb-0 small">Pro-grade Leica optics & performance</p>
                </div>
            </a>
        </div>
        
        {{-- Slide 5: OPPO --}}
        <div class="carousel-item">
            <a href="{{ route('home', ['brand' => 'OPPO']) }}#catalog">
                <img src="{{ asset('image/banners/oppo-banner.jpg') }}"
                    class="d-block w-100"
                    style="max-height: 540px; object-fit: cover;"
                    alt="OPPO Flagship">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 px-4 py-2">
                    <h3 class="fw-bold mb-0">OPPO Flagship Series</h3>
                    <p class="mb-0 small">Pro-grade Leica optics & performance</p>
                </div>
            </a>
        </div>
        
        {{-- Slide 6: Vivo --}}
        <div class="carousel-item">
            <a href="{{ route('home', ['brand' => 'Vivo']) }}#catalog">
                <img src="{{ asset('image/banners/vivo-banner.jpg') }}"
                    class="d-block w-100"
                    style="max-height: 540px; object-fit: cover;"
                    alt="Vivo Flagship">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 px-4 py-2">
                    <h3 class="fw-bold mb-0">Vivo Flagship Series</h3>
                    <p class="mb-0 small">Pro-grade Leica optics & performance</p>
                </div>
            </a>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroPhoneCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

{{-- 2. Simple Brand Category Pills + Model Search Bar --}}
<div id="catalog" class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        {{-- Brand Tabs --}}
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}#catalog"
               data-keep-scroll
               class="btn rounded-pill px-3 {{ empty($selectedBrand) || $selectedBrand === 'All' ? 'btn-dark fw-bold' : 'btn-outline-dark' }}">
                All Brands
            </a>
            @php
            $brands = $brands ?? ['iPhone', 'Samsung', 'Xiaomi', 'OPPO', 'Vivo'];
            $selectedBrand = $selectedBrand ?? request('brand');
            @endphp
            @foreach ($brands as $brand)
                <a href="{{ route('home', ['brand' => $brand]) }}#catalog"
                   data-keep-scroll
                   class="btn rounded-pill px-3 {{ ($selectedBrand ?? '') === $brand ? 'btn-dark fw-bold' : 'btn-outline-dark' }}">
                    {{ $brand }}
                </a>
            @endforeach
        </div>

        {{-- Search Model Input --}}
        <form method="GET" action="{{ route('home') }}#catalog" class="d-flex gap-2" style="min-width: 280px;">
            @if (!empty($selectedBrand) && $selectedBrand !== 'All')
                <input type="hidden" name="brand" value="{{ $selectedBrand }}">
            @endif
            <input type="text"
                   name="search"
                   value="{{ $search ?? '' }}"
                   class="form-control rounded-pill"
                   placeholder="Search model (e.g. S24, 17 Pro, Xiaomi 15)...">
            <button type="submit" class="btn btn-dark rounded-pill px-4">Search</button>
            @if (!empty($search) || (!empty($selectedBrand) && $selectedBrand !== 'All'))
                <a href="{{ route('home') }}#catalog" data-keep-scroll class="btn btn-outline-secondary rounded-pill">Reset</a>
            @endif
        </form>
    </div>

    {{-- Keep your exact existing product cards loop right below here! --}}

<div class="container text-center mt-3 mb-5">
    <a href="#products" class="btn btn-warning btn-lg rounded-pill shadow-lg fw-bold">Shop Products</a>
</div>

<section class="products-section">
    <div class="container">
        <div class="row mb-4 text-center">
            <p class="text-uppercase text-muted small">Featured collection</p>
            <h2 class="fw-bold">Shop our best iPhone models</h2>
        </div>

        <div class="row gx-4 gy-4" id="products">
            @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none text-dark">
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" style="height:250px; object-fit:contain; background:#f8f9fa; padding:15px;">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h5><a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none text-dark">{{ $product->name }}</a></h5>
                        <p class="price">${{ number_format($product->price, 2) }}</p>
                        <p class="text-muted">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                        </form>
                     </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<footer class="bg-dark text-light py-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h5 class="text-white mb-3">Shop</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Products</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-light text-decoration-none">Cart</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-white mb-3">Company</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-light text-decoration-none">About</a></li>
                    <li><a href="#" class="text-light text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-white mb-3">Support & Contact</h5>
                <p class="mb-2"><strong>Phone:</strong> +855 103 567 619</p>
                <p class="mb-3"><strong>Email:</strong> emobileshop@gmail.com</p>
            </div>
        </div>
    </div>
</footer>
@endsection

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Everything you already have in home.blade.php stays right here --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('heroPhoneCarousel');
            if (el && window.bootstrap && window.bootstrap.Carousel) {
                window.bootstrap.Carousel.getOrCreateInstance(el, {
                    interval: 5000,
                    ride: 'carousel',
                    pause: false
                });
            }
        });
    </script>