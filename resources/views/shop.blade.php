@extends('layouts.app')

@section('title', __('main.shop_meta_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/shop.css') }}">
@endpush


@section('content')
<main>

    <section class="solutions-hero" style="background-image: linear-gradient(to top, rgba(18, 24, 34, 0.8) 0%, rgba(18, 24, 34, 0.6) 50%, transparent 100%), url('{{ asset('uploads/hero-elevator.webp') }}');">
        <div class="container" data-aos="fade-up">
            <h1>{{ __('main.shop_hero_title') }}</h1>
            <p>{{ __('main.shop_hero_subtitle') }}</p>
        </div>
    </section>

    <div class="filter-bar-wrapper" id="filter-bar">
        <div class="container d-flex flex-column flex-md-row flex-wrap justify-content-center align-items-center">

            {{-- Category Filter --}}
            <div class="filter-group mb-2 mb-md-0 me-md-4">
                {{-- Desktop/Tablet Filter Dropdown --}}
                <div class="filter-dropdown d-none d-md-flex">
                    <span class="filter-label d-none d-lg-inline">{{ __('main.shop_filter_application') }}:</span>
                    <div class="dropdown">
                        <button class="btn btn-filter-dropdown dropdown-toggle" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ $categories->firstWhere('id', request('categories'))->name ?? __('main.shop_filter_all_applications') }}
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="categoryDropdown">
                            <li><a class="dropdown-item @if(empty(request('categories'))) active @endif" href="{{ route('shop.index', ['brands' => request('brands')]) }}">{{ __('main.shop_filter_all_applications') }}</a></li>
                            @foreach ($categories as $category)
                                <li><a class="dropdown-item @if(request('categories') == $category->id) active @endif" href="{{ route('shop.index', ['categories' => $category->id, 'brands' => request('brands')]) }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Mobile Filter Select --}}
                <div class="filter-select-mobile d-md-none w-100">
                    <label for="mobile-category-select" class="visually-hidden">{{ __('main.shop_filter_select_application') }}</label>
                    <select class="form-select" id="mobile-category-select" onchange="window.location.href = this.value;">
                        <option value="{{ route('shop.index', ['brands' => request('brands')]) }}">{{ __('main.shop_filter_all_applications') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ route('shop.index', ['categories' => $category->id, 'brands' => request('brands')]) }}" @if(request('categories') == $category->id) selected @endif>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Brand Filter --}}
            <div class="filter-group">
                {{-- Desktop/Tablet Filter Dropdown --}}
                <div class="filter-dropdown d-none d-md-flex">
                    <span class="filter-label d-none d-lg-inline">{{ __('main.shop_filter_manufacturer') }}:</span>
                    <div class="dropdown">
                        <button class="btn btn-filter-dropdown dropdown-toggle" type="button" id="brandDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ $brands->firstWhere('id', request('brands'))->name ?? __('main.shop_filter_all_manufacturers') }}
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="brandDropdown">
                            <li><a class="dropdown-item @if(empty(request('brands'))) active @endif" href="{{ route('shop.index', ['categories' => request('categories')]) }}">{{ __('main.shop_filter_all_manufacturers') }}</a></li>
                            @foreach ($brands as $brand)
                                <li><a class="dropdown-item @if(request('brands') == $brand->id) active @endif" href="{{ route('shop.index', ['brands' => $brand->id, 'categories' => request('categories')]) }}">{{ $brand->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Mobile Filter Select --}}
                <div class="filter-select-mobile d-md-none w-100 mt-3 mt-sm-0">
                    <label for="mobile-brand-select" class="visually-hidden">{{ __('main.shop_filter_select_manufacturer') }}</label>
                    <select class="form-select" id="mobile-brand-select" onchange="window.location.href = this.value;">
                        <option value="{{ route('shop.index', ['categories' => request('categories')]) }}">{{ __('main.shop_filter_all_manufacturers') }}</option>
                        @foreach ($brands as $brand)
                            <option value="{{ route('shop.index', ['brands' => $brand->id, 'categories' => request('categories')]) }}" @if(request('brands') == $brand->id) selected @endif>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

        </div>
    </div>

    <section class="section product-grid-section">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-5">
                @forelse ($products as $product)
                <div class="col" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="solution-card">
                        <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $product->slug]) }}" class="card-image-wrapper">
                            <img loading="lazy" fetchpriority="{{ $loop->index < 3 ? 'high' : 'low' }}" src="{{ asset('uploads/products/thumbnails/' . $product->main_image) }}" onerror="this.src='https://placehold.co/600x400/f8f9fa/ccc?text=Image+Not+Available'" alt="{{ $product->name }}" class="card-image">
                        </a>
                        <div class="card-content">
                            <p class="card-tags">
                                {{ $product->category->name ?? __('main.shop_uncategorized') }} | {{ $product->brand->name ?? __('main.shop_na') }}
                            </p>
                            <h5 class="card-title">
                                <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $product->slug]) }}" class="text-decoration-none" style="color: inherit;">
                                    {{ $product->name }}
                                </a>
                            </h5>
                            <p class="card-description">{{ Str::limit($product->tagline, 85) }}</p>

                            <div class="card-specs">
                                <div class="spec-item" title="Max Speed"><i class="fas fa-tachometer-alt"></i><span class="spec-value">{{ optional($product->specifications)->max_speed_mps ?? __('main.shop_na') }}</span><span class="spec-label">m/s</span></div>
                                <div class="spec-item" title="Max Capacity"><i class="fas fa-weight-hanging"></i><span class="spec-value">{{ optional($product->specifications)->capacity_kg ?? __('main.shop_na') }}</span><span class="spec-label">kg</span></div>
                                <div class="spec-item" title="Max Stops"><i class="fas fa-building"></i><span class="spec-value">{{ optional($product->specifications)->max_stops ?? __('main.shop_na') }}</span><span class="spec-label">{{ __('main.shop_stops') }}</span></div>
                            </div>

                            <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $product->slug]) }}" class="btn-view-details">
                                {{ __('main.shop_view_details_button') }}
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="col-12" data-aos="fade-in">
                        <div class="text-center py-5 bg-white rounded-3 border">
                            <i class="fas fa-box-open fa-3x text-secondary mb-3"></i>
                            <h4 class="text-dark">{{ __('main.shop_no_results_title') }}</h4>
                            <p class="text-muted">{{ __('main.shop_no_results_subtitle') }}</p>
                             <a href="{{ route('shop.index', ['locale' => app()->getLocale()]) }}" class="btn btn-primary mt-3" style="background-color: var(--color-primary); border-radius: 50px; padding: 10px 30px;">{{ __('main.shop_clear_filters_button') }}</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
            <div class="mt-5 pt-4" data-aos="fade-in">
                {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
            @endif
        </div>
    </section>

    <section class="section brand-carousel-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.shop_brands_title') }}</h2>
            <div class="swiper brand-swiper" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper-wrapper">
                    @foreach($brands as $brand)
                        @if($brand->image)
                        <div class="swiper-slide">
                            <div class="brand-logo-card">
                                <img
                                    src="{{ asset('uploads/brands/' . $brand->image) }}"
                                    alt="{{ $brand->name }} Logo"
                                    class="brand-logo-image"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section contact-cta-section">
        <div class="container" data-aos="fade-up">
            <h2>{{ __('main.shop_cta_title') }}</h2>
            <p>{{ __('main.shop_cta_subtitle') }}</p>
            <a href="{{ route('home.contact', ['locale' => app()->getLocale()]) }}" class="btn-cta">
                {{ __('main.shop_cta_button') }} <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

</main>
@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isMobile = window.matchMedia('(max-width: 767.98px)').matches;

        const ensureStylesheet = (id, href) => {
            if (document.querySelector(`link[data-asset-id="${id}"]`)) {
                return Promise.resolve();
            }
            return new Promise((resolve, reject) => {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = href;
                link.dataset.assetId = id;
                link.onload = resolve;
                link.onerror = () => reject(new Error(`Failed to load CSS: ${href}`));
                document.head.appendChild(link);
            });
        };

        const ensureScript = (id, src) => {
            if (document.getElementById(id)) {
                if (document.getElementById(id).hasAttribute('data-loaded')) {
                    return Promise.resolve();
                }
                return new Promise((resolve, reject) => {
                    document.getElementById(id).addEventListener('load', resolve, { once: true });
                    document.getElementById(id).addEventListener('error', reject, { once: true });
                });
            }
            return new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.id = id;
                script.src = src;
                script.async = true;
                script.onload = () => {
                    script.setAttribute('data-loaded', 'true');
                    resolve();
                };
                script.onerror = () => reject(new Error(`Failed to load script: ${src}`));
                document.head.appendChild(script);
            });
        };

        const loadAOS = () => ensureScript('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js')
            .then(() => {
                if (window.AOS) {
                    window.AOS.init({
                        duration: isMobile ? 400 : 800,
                        once: true,
                        offset: isMobile ? 20 : 60,
                        delay: isMobile ? 0 : 120,
                        easing: 'ease-out'
                    });
                }
            })
            .catch(err => console.warn('AOS failed to load:', err));

        const loadBrandSwiper = () => Promise.all([
            // Defer Swiper CSS loading
            new Promise((resolve) => {
                const link = document.createElement('link');
                link.rel = 'preload';
                link.href = @json(asset('assets/css/swiper-bundle.min.css'));
                link.as = 'style';
                link.onload = function() { this.onload = null; this.rel = 'stylesheet'; resolve(); };
                link.onerror = () => resolve(); // Don't block on CSS load failure
                document.head.appendChild(link);
            }),
            ensureScript('swiper-js', @json(asset('assets/js/swiper-bundle.min.js')))
        ]).then(() => {
            if (typeof Swiper === 'undefined') return;
            new Swiper('.brand-swiper', {
                loop: true,
                slidesPerView: 'auto',
                spaceBetween: 80,
                centeredSlides: true,
                speed: 3000,
                autoplay: { delay: 2000, disableOnInteraction: false },
                allowTouchMove: false
            });
        }).catch(err => console.warn('Swiper failed to load:', err));

        const brandSwiperEl = document.querySelector('.brand-swiper');
        if (brandSwiperEl) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        loadBrandSwiper();
                        obs.disconnect();
                    }
                });
            }, { rootMargin: '0px 0px 150px 0px' });
            observer.observe(brandSwiperEl);
            setTimeout(loadBrandSwiper, isMobile ? 2500 : 1200);
        }

        const aosElements = document.querySelectorAll('[data-aos]');
        if (aosElements.length) {
            if (isMobile) {
                setTimeout(loadAOS, 1000);
            } else if ('requestIdleCallback' in window) {
                window.requestIdleCallback(loadAOS, { timeout: 1500 });
            } else {
                setTimeout(loadAOS, 600);
            }
        }
    });
</script>
@endpush