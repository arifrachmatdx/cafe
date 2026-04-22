@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    {{-- Header halaman --}}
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
    <section class="pt-0 pb-0 bg-very-light-gray border-bottom border-color-transparent-dark-very-light">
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
                    <li>
                        <a href="javascript:void(0);" data-filter="coffee">Coffee</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-filter="noncoffee">Non Coffee</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-filter="food">Food</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-filter="snack">Snack</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-filter="dessert">Dessert</a>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- List menu --}}
    <section class="pt-0">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4" id="menu-list">
                {{-- Coffee --}}
                <div class="col mb-4 menu-item" data-category="coffee">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Cappuccino">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Coffee</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Cappuccino</div>
                            <p class="mb-15px">Kopi susu creamy dengan foam lembut dan aroma khas.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp25.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4 menu-item" data-category="coffee">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Americano">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Coffee</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Americano</div>
                            <p class="mb-15px">Espresso dengan karakter bold dan rasa yang clean.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp22.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Non Coffee --}}
                <div class="col mb-4 menu-item" data-category="noncoffee">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Matcha Latte">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Non Coffee</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Matcha Latte</div>
                            <p class="mb-15px">Minuman creamy dengan rasa matcha yang lembut.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp24.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4 menu-item" data-category="noncoffee">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Chocolate">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Non Coffee</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Chocolate</div>
                            <p class="mb-15px">Minuman coklat hangat atau dingin yang rich dan smooth.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp23.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Food --}}
                <div class="col mb-4 menu-item" data-category="food">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Chicken Rice Bowl">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Food</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Chicken Rice Bowl</div>
                            <p class="mb-15px">Rice bowl praktis dengan ayam gurih dan saus spesial.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp32.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4 menu-item" data-category="food">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Spaghetti">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Food</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Spaghetti Bolognese</div>
                            <p class="mb-15px">Pasta dengan saus bolognese kaya rasa dan daging cincang.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp35.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Snack --}}
                <div class="col mb-4 menu-item" data-category="snack">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="French Fries">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Snack</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">French Fries</div>
                            <p class="mb-15px">Kentang goreng renyah, cocok untuk sharing.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp18.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4 menu-item" data-category="snack">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Onion Rings">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Snack</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Onion Rings</div>
                            <p class="mb-15px">Cemilan gurih dengan tekstur crispy di luar.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp19.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Dessert --}}
                <div class="col mb-4 menu-item" data-category="dessert">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Croffle">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Dessert</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Croffle</div>
                            <p class="mb-15px">Perpaduan croissant dan waffle yang crunchy.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp20.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4 menu-item" data-category="dessert">
                    <div class="bg-white border-radius-6px overflow-hidden box-shadow-medium h-100">
                        <img src="https://placehold.co/800x605" class="w-100" alt="Cheesecake">
                        <div class="p-8">
                            <span class="fs-14 fw-600 text-red text-uppercase d-block mb-5px">Dessert</span>
                            <div class="alt-font fs-30 text-dark-gray mb-10px">Cheesecake</div>
                            <p class="mb-15px">Dessert lembut dengan rasa creamy dan manis pas.</p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-600 text-base-color fs-20">Rp28.000</div>
                                <a href="javascript:void(0);" class="btn btn-small btn-dark-gray btn-round-edge">
                                    Tambah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Empty state filter --}}
            <div class="row" id="empty-state" style="display: none;">
                <div class="col-12 text-center">
                    <div class="bg-white border-radius-6px p-8 box-shadow-small">
                        <h3 class="alt-font text-dark-gray mb-10px">Menu tidak ditemukan</h3>
                        <p class="mb-0">Coba pilih kategori lain atau ubah kata kunci pencarian.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterLinks = document.querySelectorAll('[data-filter]');
            const menuItems = document.querySelectorAll('.menu-item');
            const searchInput = document.querySelector('input[type="text"]');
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

                emptyState.style.display = visibleCount === 0 ? '' : 'none';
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