@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <section class="ipad-top-space-margin cover-background p-0 md-background-position-left-center"
             style="background-image: url('https://placehold.co/1920x320')">
        <div class="container">
            <div class="row align-items-center justify-content-center" style="min-height: 260px;">
                <div class="col-lg-7 col-md-9 position-relative text-center page-title-extra-large">
                    <h1 class="alt-font fw-400 text-dark-gray text-uppercase ls-minus-1px mb-0 fs-100 lg-fs-70 md-fs-50 sm-fs-40">
                        Menu
                    </h1>
                    <h2 class="m-auto text-red fw-600 text-uppercase mb-0">
                        <span class="h-2px w-5px bg-red d-inline-block align-middle me-5px"></span>
                        Pesan makanan dan minuman favoritmu
                        <span class="h-2px w-5px bg-red d-inline-block align-middle ms-5px"></span>
                    </h2>
                </div>
            </div>
        </div>
    </section>

    {{-- Search + info --}}
    <section class="pt-0 pb-4 bg-very-light-gray border-bottom border-color-transparent-dark-very-light">
        <div class="container">
            <div class="row g-3 g-lg-4 align-items-stretch menu-info-row">
                <div class="col-lg-3 col-12">
                    <div class="menu-info-title">
                        <div class="alt-font fs-26 text-dark-gray text-center text-lg-start">
                            Pilih Menu
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-12">
                    <div class="menu-info-search">
                        <form action="javascript:void(0);" method="GET" class="w-100">
                            <div class="position-relative">
                                <input type="text"
                                       id="menu-search"
                                       class="form-control border-radius-6px ps-20px pe-50px bg-white"
                                       placeholder="Cari menu favoritmu...">
                                <i class="feather icon-feather-search position-absolute top-50 end-0 translate-middle-y me-20px text-medium-gray"></i>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-3 col-12">
                    <div class="menu-info-table">
                        <span class="fs-17 text-dark-gray">
                            Meja:
                            <span class="fw-600 text-base-color">{{ session('table_number', 'Belum dipilih') }}</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter kategori --}}
    <section class="pt-4 pb-4">
        <div class="container">
            <div class="category-scroll-wrap">
                <ul class="category-scroll-list" id="category-scroll-list">
                    <li class="active">
                        <a href="javascript:void(0);" data-filter="all">Semua</a>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <a href="javascript:void(0);" data-filter="{{ $category->slug }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- List menu --}}
    <section class="pt-0">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($menus->count())
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4" id="menu-list">
                    @foreach($menus as $menu)
                        <div class="col mb-4 menu-item" data-category="{{ $menu->category->slug ?? 'uncategorized' }}">
                            <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                                <img src="{{ $menu->image ? asset($menu->image) : 'https://placehold.co/800x605' }}"
                                     class="w-100"
                                     alt="{{ $menu->name }}"
                                     style="height: 220px; object-fit: cover;">

                                <div class="p-8">
                                    <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">
                                        {{ $menu->category->name ?? 'Tanpa Kategori' }}
                                    </span>

                                    <div class="alt-font fs-30 text-dark-gray mb-10px">
                                        {{ $menu->name }}
                                    </div>

                                    <p class="mb-15px">
                                        {{ $menu->description ?: 'Menu tersedia untuk dipesan.' }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="fw-600 text-base-color fs-20">
                                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                                        </div>

                                        <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-small btn-dark-gray btn-round-edge">
                                                Tambah
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row" id="empty-state" style="display: none;">
                    <div class="col-12 text-center">
                        <div class="bg-white border-radius-6px p-8 box-shadow-small">
                            <h3 class="alt-font text-dark-gray mb-10px">Menu tidak ditemukan</h3>
                            <p class="mb-0">Coba pilih kategori lain atau ubah kata kunci pencarian.</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <div class="bg-white border-radius-6px p-8 box-shadow-small">
                            <h3 class="alt-font text-dark-gray mb-10px">Belum ada menu</h3>
                            <p class="mb-0">Silakan tambahkan data menu terlebih dahulu dari admin.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Sticky cart summary --}}
    <section class="pt-0">
        <div class="container">
            <div class="bg-dark-gray border-radius-6px p-6 d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-white md-mb-15px">
                    <div class="alt-font fs-28">Keranjang kamu</div>
                    <div class="opacity-8">
                        {{ collect(session('cart', []))->sum('quantity') }} item dipilih
                    </div>
                </div>

                <a href="{{ route('cart.index') }}" class="btn btn-medium btn-base-color btn-round-edge btn-box-shadow">
                    Buka Keranjang
                </a>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterLinks = document.querySelectorAll('[data-filter]');
            const menuItems = document.querySelectorAll('.menu-item');
            const searchInput = document.getElementById('menu-search');
            const emptyState = document.getElementById('empty-state');

            let activeCategory = 'all';
            let keyword = '';

            function applyFilter() {
                let visibleCount = 0;

                menuItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    const text = item.innerText.toLowerCase();

                    const matchCategory = activeCategory === 'all' || category === activeCategory;
                    const matchKeyword = keyword === '' || text.includes(keyword);

                    if (matchCategory && matchKeyword) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? '' : 'none';
                }
            }

            filterLinks.forEach(link => {
                link.addEventListener('click', function () {
                    filterLinks.forEach(l => l.parentElement.classList.remove('active'));
                    this.parentElement.classList.add('active');
                    activeCategory = this.getAttribute('data-filter');
                    applyFilter();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    keyword = this.value.toLowerCase().trim();
                    applyFilter();
                });
            }
        });
    </script>
@endsection