<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>@yield('title', 'Cafe')</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta name="description" content="Cafe Website">

    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/apple-touch-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/apple-touch-icon-114x114.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="{{ asset('css/vendors.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/icon.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}"/>
    <link rel="stylesheet" href="{{ asset('demos/restaurant/restaurant.css') }}"/>
</head>
<body
    data-mobile-nav-trigger-alignment="right"
    data-mobile-nav-style="modern"
    data-mobile-nav-bg-color="#383632"
    class="custom-cursor">

    <div class="cursor-page-inner">
        <div class="circle-cursor circle-cursor-inner"></div>
        <div class="circle-cursor circle-cursor-outer"></div>
    </div>

    @include('partials.header')

    @yield('content')

    <div class="floating-cart-button">
        <a href="{{ route('cart.index') }}" class="floating-cart-link-icon" aria-label="Keranjang">
            <i class="feather icon-feather-shopping-cart"></i>
            <span class="floating-cart-badge">
                {{ collect(session('cart', []))->sum('quantity') }}
            </span>
        </a>
    </div>

    @include('partials.footer')

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/vendors.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbarCollapse = document.getElementById('navbarNav');
            const floatingCart = document.querySelector('.floating-cart-button');

            if (navbarCollapse && floatingCart) {
                navbarCollapse.addEventListener('show.bs.collapse', function () {
                    floatingCart.style.display = 'none';
                });

                navbarCollapse.addEventListener('hidden.bs.collapse', function () {
                    floatingCart.style.display = '';
                });
            }
        });
    </script>
</body>
</html>