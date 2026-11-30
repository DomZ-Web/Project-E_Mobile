@extends('layouts.app')

@section('content')
<div class="container-fluid px-0 mb-1">
    <section class="hero-section" style="background-image: url('https://www.apple.com/v/iphone-17-pro/a/images/overview/welcome/hero_endframe__xdzisdq1ppem_xlarge.jpg');"></section>
</div>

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