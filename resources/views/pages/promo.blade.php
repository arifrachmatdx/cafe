@extends('layouts.app')

@section('title', 'Promo')

@section('content')
<section class="ipad-top-space-margin page-title-big-typography cover-background p-0 md-background-position-left-center"
         style="background-image: url('https://placehold.co/1920x400')">
    <div class="container">
        <div class="row align-items-center justify-content-center small-screen">
            <div class="col-lg-6 col-md-8 position-relative text-center page-title-extra-large">
                <h1 class="alt-font text-dark-gray text-uppercase ls-minus-1px mb-0">Promo</h1>

                <h2 class="m-auto text-red fw-600 text-uppercase mb-0">
                    <span class="h-2px w-5px bg-red d-inline-block align-middle me-5px"></span>
                    Promo aktif cafe
                    <span class="h-2px w-5px bg-red d-inline-block align-middle ms-5px"></span>
                </h2>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container text-center">
        <h2 class="alt-font text-dark-gray">Belum ada promo</h2>
        <p>Nanti promo aktif dari database akan tampil di halaman ini.</p>
    </div>
</section>
@endsection