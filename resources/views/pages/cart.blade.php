@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<section class="ipad-top-space-margin cover-background p-0"
         style="background-image: url('https://placehold.co/1920x320')">
    <div class="container">
        <div class="row align-items-center justify-content-center" style="min-height: 260px;">
            <div class="col-lg-7 col-md-9 text-center">
                <h1 class="alt-font fw-400 text-dark-gray text-uppercase ls-minus-1px mb-0">
                    Keranjang
                </h1>
                <h2 class="m-auto text-red fw-600 text-uppercase mb-0">
                    <span class="h-2px w-5px bg-red d-inline-block align-middle me-5px"></span>
                    Review pesananmu
                    <span class="h-2px w-5px bg-red d-inline-block align-middle ms-5px"></span>
                </h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if(count($cart) > 0)
            <div class="row">
                <div class="col-lg-8 md-mb-30px">
                    @foreach($cart as $item)
                        <div class="bg-white border-radius-6px box-shadow-medium p-4 mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center md-mb-15px">
                                    <img src="{{ $item['image'] ? asset($item['image']) : 'https://placehold.co/120x120' }}"
                                         alt="{{ $item['name'] }}"
                                         class="rounded-circle"
                                         style="width: 90px; height: 90px; object-fit: cover;">
                                </div>

                                <div class="col-md-4 md-mb-15px">
                                    <h5 class="alt-font text-dark-gray mb-1">{{ $item['name'] }}</h5>
                                    <div class="text-base-color fw-600">
                                        Rp{{ number_format($item['price'], 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="col-md-3 md-mb-15px">
                                    <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="d-flex align-items-center gap-2">
                                            <input type="number"
                                                   name="quantity"
                                                   value="{{ $item['quantity'] }}"
                                                   min="1"
                                                   class="form-control">

                                            <button type="submit" class="btn btn-small btn-dark-gray btn-round-edge">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="col-md-2 md-mb-15px text-md-end">
                                    <div class="fw-600 text-dark-gray">
                                        Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="col-md-1 text-md-end">
                                    <form action="{{ route('cart.remove', $item['menu_id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-very-small btn-danger btn-round-edge">
                                            X
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-lg-4">
                    <div class="bg-white border-radius-6px box-shadow-medium p-5">
                        <h4 class="alt-font text-dark-gray mb-4">Ringkasan</h4>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Item</span>
                            <strong>{{ $cartSummary['total_items'] }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-4">
                            <span>Total Harga</span>
                            <strong class="text-base-color">
                                Rp{{ number_format($cartSummary['total_price'], 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="javascript:void(0);" class="btn btn-large btn-base-color btn-round-edge">
                                Checkout
                            </a>

                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-large btn-dark-gray btn-round-edge w-100">
                                    Kosongkan Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <div class="bg-white border-radius-6px box-shadow-medium p-5">
                        <h3 class="alt-font text-dark-gray mb-3">Keranjang masih kosong</h3>
                        <p class="mb-4">Belum ada menu yang ditambahkan.</p>
                        <a href="{{ route('menu.index') }}" class="btn btn-large btn-dark-gray btn-round-edge">
                            Buka Menu
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection