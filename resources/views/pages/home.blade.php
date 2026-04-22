@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero singkat --}}
    <section class="home-order-hero cover-background"
             style="background-image: url('https://placehold.co/1920x900')">
        <div class="hero-overlay"></div>

        <div class="container position-relative">
            <div class="row align-items-center justify-content-center">
                <div class="col-xl-7 col-lg-8 col-md-10 text-center">
                    <span class="fs-14 fw-600 text-red text-uppercase mb-15px d-inline-block">
                        Dine in ordering
                    </span>

                    <h1 class="alt-font text-white home-order-title mb-15px">
                        Pesan menu cafe<br>lebih cepat dan praktis
                    </h1>

                    <p class="text-white opacity-8 fs-17 mb-25px home-order-subtitle">
                        Pilih menu favoritmu, masukkan ke keranjang, lalu checkout langsung dari meja.
                    </p>

                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                        <a href="{{ route('menu.index') }}"
                           class="btn btn-large btn-switch-text btn-base-color btn-round-edge btn-box-shadow">
                            <span>
                                <span class="btn-double-text" data-text="Pesan Sekarang">Pesan Sekarang</span>
                                <span><i class="feather icon-feather-arrow-right"></i></span>
                            </span>
                        </a>

                        <a href="{{ route('promo.index') }}"
                           class="btn btn-large btn-switch-text btn-transparent-white-light border-color-transparent-white-light btn-round-edge">
                            <span>
                                <span class="btn-double-text" data-text="Lihat Promo">Lihat Promo</span>
                                <span><i class="feather icon-feather-tag"></i></span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Info meja --}}
    <section class="pt-4 pb-4 bg-very-light-gray border-bottom border-color-transparent-dark-very-light">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-4 col-md-12">
                    <div class="text-center text-lg-start">
                        <span class="fs-16 text-dark-gray">Mode:</span>
                        <span class="fw-600 text-base-color">Dine In</span>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="text-center">
                        <span class="fs-16 text-dark-gray">Meja:</span>
                        <span class="fw-600 text-base-color">{{ session('table_number', 'Belum dipilih') }}</span>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 text-center text-lg-end">
                    <a href="{{ route('menu.index') }}"
                       class="btn btn-medium btn-dark-gray btn-round-edge btn-box-shadow">
                        Mulai Pilih Menu
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Shortcut utama --}}
    <section class="pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-7 text-center">
                    <span class="fs-14 fw-600 text-red text-uppercase mb-10px d-block">
                        Akses cepat
                    </span>
                    <h2 class="alt-font text-dark-gray mb-0">Langsung ke yang kamu butuhkan</h2>
                </div>
            </div>

            <div class="row row-cols-2 row-cols-md-2 row-cols-xl-4 g-3">
                <div class="col">
                    <div class="bg-white border-radius-6px p-4 box-shadow-medium h-100 text-center shortcut-card">
                        <div class="mb-15px">
                            <i class="feather icon-feather-menu icon-large text-base-color"></i>
                        </div>
                        <div class="alt-font text-dark-gray fs-24 mb-10px">Menu</div>
                        <p class="mb-15px shortcut-text">Lihat semua makanan dan minuman.</p>
                        <a href="{{ route('menu.index') }}" class="btn btn-very-small btn-dark-gray btn-round-edge">Buka</a>
                    </div>
                </div>

                <div class="col">
                    <div class="bg-white border-radius-6px p-4 box-shadow-medium h-100 text-center shortcut-card">
                        <div class="mb-15px">
                            <i class="feather icon-feather-tag icon-large text-base-color"></i>
                        </div>
                        <div class="alt-font text-dark-gray fs-24 mb-10px">Promo</div>
                        <p class="mb-15px shortcut-text">Cek promo aktif sebelum checkout.</p>
                        <a href="{{ route('promo.index') }}" class="btn btn-very-small btn-dark-gray btn-round-edge">Buka</a>
                    </div>
                </div>

                <div class="col">
                    <div class="bg-white border-radius-6px p-4 box-shadow-medium h-100 text-center shortcut-card">
                        <div class="mb-15px">
                            <i class="feather icon-feather-shopping-cart icon-large text-base-color"></i>
                        </div>
                        <div class="alt-font text-dark-gray fs-24 mb-10px">Keranjang</div>
                        <p class="mb-15px shortcut-text">Cek item sebelum checkout.</p>
                        <a href="javascript:void(0);" class="btn btn-very-small btn-dark-gray btn-round-edge">Buka</a>
                    </div>
                </div>

                <div class="col">
                    <div class="bg-white border-radius-6px p-4 box-shadow-medium h-100 text-center shortcut-card">
                        <div class="mb-15px">
                            <i class="feather icon-feather-file-text icon-large text-base-color"></i>
                        </div>
                        <div class="alt-font text-dark-gray fs-24 mb-10px">Pesanan</div>
                        <p class="mb-15px shortcut-text">Pantau status pesananmu.</p>
                        <a href="javascript:void(0);" class="btn btn-very-small btn-dark-gray btn-round-edge">Buka</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori swipe --}}
    <section class="bg-very-light-gray pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-7 text-center">
                    <span class="fs-14 fw-600 text-red text-uppercase mb-10px d-block">
                        Kategori favorit
                    </span>
                    <h2 class="alt-font text-dark-gray mb-0">Pilih sesuai selera</h2>
                </div>
            </div>

            <div class="category-scroll-wrap">
                <div class="home-category-scroll">
                    <a href="javascript:void(0);" class="home-category-item">
                        <img src="https://placehold.co/140x140" class="rounded-circle mb-10px" alt="">
                        <div class="alt-font fs-22 text-dark-gray">Coffee</div>
                    </a>

                    <a href="javascript:void(0);" class="home-category-item">
                        <img src="https://placehold.co/140x140" class="rounded-circle mb-10px" alt="">
                        <div class="alt-font fs-22 text-dark-gray">Non Coffee</div>
                    </a>

                    <a href="javascript:void(0);" class="home-category-item">
                        <img src="https://placehold.co/140x140" class="rounded-circle mb-10px" alt="">
                        <div class="alt-font fs-22 text-dark-gray">Snack</div>
                    </a>

                    <a href="javascript:void(0);" class="home-category-item">
                        <img src="https://placehold.co/140x140" class="rounded-circle mb-10px" alt="">
                        <div class="alt-font fs-22 text-dark-gray">Food</div>
                    </a>

                    <a href="javascript:void(0);" class="home-category-item">
                        <img src="https://placehold.co/140x140" class="rounded-circle mb-10px" alt="">
                        <div class="alt-font fs-22 text-dark-gray">Dessert</div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Menu populer --}}
    <section class="pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-7 text-center">
                    <span class="fs-14 fw-600 text-red text-uppercase mb-10px d-block">
                        Rekomendasi
                    </span>
                    <h2 class="alt-font text-dark-gray mb-0">Menu populer hari ini</h2>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
                <div class="col">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="">
                        <div class="p-4 p-lg-5 text-center">
                            <div class="alt-font fs-28 text-dark-gray mb-10px">Cappuccino</div>
                            <p class="mb-10px home-product-text">Kopi susu creamy dengan foam lembut.</p>
                            <div class="fw-600 text-base-color fs-20 mb-15px">Rp25.000</div>
                            <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">Tambah</a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="">
                        <div class="p-4 p-lg-5 text-center">
                            <div class="alt-font fs-28 text-dark-gray mb-10px">Es Kopi Susu</div>
                            <p class="mb-10px home-product-text">Signature kopi susu favorit pelanggan.</p>
                            <div class="fw-600 text-base-color fs-20 mb-15px">Rp22.000</div>
                            <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">Tambah</a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="">
                        <div class="p-4 p-lg-5 text-center">
                            <div class="alt-font fs-28 text-dark-gray mb-10px">French Fries</div>
                            <p class="mb-10px home-product-text">Kentang goreng renyah, cocok untuk sharing.</p>
                            <div class="fw-600 text-base-color fs-20 mb-15px">Rp18.000</div>
                            <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">Tambah</a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="">
                        <div class="p-4 p-lg-5 text-center">
                            <div class="alt-font fs-28 text-dark-gray mb-10px">Croffle</div>
                            <p class="mb-10px home-product-text">Perpaduan croissant dan waffle yang crunchy.</p>
                            <div class="fw-600 text-base-color fs-20 mb-15px">Rp20.000</div>
                            <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">Tambah</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 mt-lg-5">
                <div class="col-12 text-center">
                    <a href="{{ route('menu.index') }}" class="btn btn-large btn-dark-gray btn-round-edge btn-box-shadow">
                        Lihat Semua Menu
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Promo --}}
    <section class="bg-dark-gray cover-background home-promo-section"
             style="background-image: url('https://placehold.co/1920x700')">
        <div class="opacity-medium bg-dark-gray"></div>
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8 text-center">
                    <span class="fs-14 fw-600 text-red text-uppercase mb-15px d-block">
                        Promo hari ini
                    </span>

                    <h2 class="alt-font text-white mb-20px">
                        Dapatkan penawaran menarik sebelum checkout
                    </h2>

                    <p class="text-white opacity-8 mb-25px">
                        Lihat promo aktif cafe dan gunakan sebelum pesanan dikonfirmasi.
                    </p>

                    <a href="{{ route('promo.index') }}"
                       class="btn btn-large btn-base-color btn-round-edge btn-box-shadow">
                        Buka Halaman Promo
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection