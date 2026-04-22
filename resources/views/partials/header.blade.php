<header>
    <nav class="navbar navbar-expand-lg header-transparent bg-transparent header-reverse" data-header-hover="light">
        <div class="container-fluid align-items-center">
            <div class="header-left d-flex align-items-center">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/demo-restaurant-logo-white.png') }}"
                         data-at2x="{{ asset('images/demo-restaurant-logo-white@2x.png') }}"
                         alt=""
                         class="default-logo">

                    <img src="{{ asset('images/demo-restaurant-logo-black.png') }}"
                         data-at2x="{{ asset('images/demo-restaurant-logo-black@2x.png') }}"
                         alt=""
                         class="alt-logo">

                    <img src="{{ asset('images/demo-restaurant-logo-black.png') }}"
                         data-at2x="{{ asset('images/demo-restaurant-logo-black@2x.png') }}"
                         alt=""
                         class="mobile-logo">
                </a>
            </div>

            <div class="col-auto d-lg-none ms-auto">
                <button class="navbar-toggler float-start"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarNav"
                        aria-controls="navbarNav"
                        aria-label="Toggle navigation">
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="header-center d-flex justify-content-center flex-grow-1">
                    <ul class="navbar-nav alt-font ls-1px text-center">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('menu.index') }}" class="nav-link">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void(0);" class="nav-link">Pesanan</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('promo.index') }}" class="nav-link">Promo</a>
                        </li>
                    </ul>
                </div>

                <div class="header-right d-flex justify-content-end align-items-center">
                    <div class="header-icon w-100">
                        <div class="header-action-desktop d-none d-lg-flex align-items-center gap-10px justify-content-end">
                            @auth
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="btn border-1 btn-transparent-white-light border-color-transparent-white-light btn-small btn-rounded">
                                        <span>
                                            <span><i class="feather icon-feather-home"></i></span>
                                            <span class="btn-double-text" data-text="Admin">Admin</span>
                                        </span>
                                    </a>
                                @else
                                    <a href="{{ route('user.home') }}"
                                       class="btn border-1 btn-transparent-white-light border-color-transparent-white-light btn-small btn-rounded">
                                        <span>
                                            <span><i class="feather icon-feather-user"></i></span>
                                            <span class="btn-double-text" data-text="Akun">Akun</span>
                                        </span>
                                    </a>
                                @endif

                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            class="btn border-1 btn-transparent-white-light border-color-transparent-white-light btn-small btn-rounded">
                                        <span>
                                            <span><i class="feather icon-feather-log-out"></i></span>
                                            <span class="btn-double-text" data-text="Logout">Logout</span>
                                        </span>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}"
                                   class="btn border-1 btn-transparent-white-light border-color-transparent-white-light btn-small btn-rounded">
                                    <span>
                                        <span><i class="feather icon-feather-log-in"></i></span>
                                        <span class="btn-double-text" data-text="Login">Login</span>
                                    </span>
                                </a>
                            @endauth
                        </div>

                        <div class="header-action-mobile d-lg-none">
                            @auth
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="mobile-menu-action-btn">Admin</a>
                                @else
                                    <a href="{{ route('user.home') }}" class="mobile-menu-action-btn">Akun</a>
                                @endif

                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="mobile-menu-action-btn mobile-menu-action-btn-full">
                                        Logout
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="mobile-menu-action-btn">
                                    Login
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>