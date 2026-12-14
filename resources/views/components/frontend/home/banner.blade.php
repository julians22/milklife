@props(['promotions' => $promotions])
<div class="section" style="overflow: hidden;">
    <div class="hero-banner">
        <picture>
            <!-- mobile: portrait crop -->
            <source media="(max-width: 640px)" srcset="{{ asset('img/banner/mobile-banner.jpg') }}">
            <!-- desktop: landscape crop -->
            <img class="hero-img" src="{{ asset('img/banner/desktop-banner.jpg') }}" alt="Alpine ridge at sunrise, viewed from the approach trail">
        </picture>
    </div>
</div>


