<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E_Mobile Shop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7/dist/ionicons/ionicons.esm.js"></script>
</head>
<body class="@yield('body_class')">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 text-uppercase" href="{{ route('home') }}">
            <span class="text-white">E_Mobile </span><span class="text-warning">Shop</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <a href="{{ route('home') }}" class="btn btn-outline-light px-3 rounded-pill">Home</a>

                @auth
                    @if(auth()->user()->is_staff)
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-info px-3 rounded-pill">
                            <ion-icon name="grid-outline"></ion-icon> Dashboard
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-info px-3 rounded-pill">
                            <ion-icon name="receipt-outline"></ion-icon> My Orders
                        </a>
                    @endif
                @endauth

                <a href="{{ route('cart.index') }}" class="btn btn-warning px-3 rounded-pill fw-bold">
                    <ion-icon name="cart-outline"></ion-icon> Cart
                </a>

                 @auth
                    <a href="{{ route('account.edit') }}" class="d-flex align-items-center gap-2 bg-secondary bg-opacity-25 px-3 py-1 rounded-pill border text-decoration-none">
                        <span class="text-white-50 small">Welcome,</span>
                        <span class="fw-bold text-info">{{ auth()->user()->username }}</span>
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-danger px-3 rounded-pill btn-sm fw-bold">Logout</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-info px-3 rounded-pill btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-success px-3 rounded-pill btn-sm fw-bold">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
        (function () {
            const STORAGE_KEY = 'emobile_scroll_pos_' + window.location.pathname;

            // Save scroll position right before a form is submitted
            document.addEventListener('submit', function () {
                sessionStorage.setItem(STORAGE_KEY, String(window.scrollY));
            }, true);

            // Save scroll position when clicking action buttons/links with data-keep-scroll
            document.addEventListener('click', function (e) {
                const target = e.target.closest('button, a[data-keep-scroll]');
                if (target) {
                    sessionStorage.setItem(STORAGE_KEY, String(window.scrollY));
                }
            }, true);

            // Restore scroll position after page load/redirect
            window.addEventListener('load', function () {
                const savedY = sessionStorage.getItem(STORAGE_KEY);
                if (savedY !== null) {
                    sessionStorage.removeItem(STORAGE_KEY);
                    const y = parseInt(savedY, 10);
                    if (!Number.isNaN(y) && y > 0) {
                        requestAnimationFrame(() => {
                            window.scrollTo({ top: y, left: 0, behavior: 'instant' });
                        });
                    }
                }
            });
        })();
    </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<main class="container-fluid px-0">
    @yield('content')
</main>
</body>
</html>