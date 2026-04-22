<footer class="pb-0 bg-very-light-gray">
    <div class="container">
        <div class="row align-items-center justify-content-between pt-4 pb-4">
            <div class="col-lg-4 text-center text-lg-start md-mb-15px">
                <a href="{{ route('home') }}" class="footer-logo">
                    <img src="{{ asset('images/demo-restaurant-logo-black.png') }}"
                         data-at2x="{{ asset('images/demo-restaurant-logo-black@2x.png') }}"
                         alt="">
                </a>
            </div>

            <div class="col-lg-4 text-center md-mb-15px">
                <p class="mb-0">Order cafe dine in lebih cepat dan praktis.</p>
            </div>

            <div class="col-lg-4 text-center text-lg-end">
                <p class="mb-0">© {{ date('Y') }} Cafe Website</p>
            </div>
        </div>
    </div>
</footer>