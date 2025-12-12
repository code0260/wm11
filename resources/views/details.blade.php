@extends('layouts.app')

@section('title', $product->name . ' - ' . __('main.company_name'))
@section('meta_description', $product->overview ?? __('main.home_meta_description'))
@section('og_image', $product->main_image ? asset('uploads/products/' . $product->main_image) : asset('assets/images/og-image.jpg'))

{{-- Structured Data (JSON-LD) for Product - v2.0 --}}
@push('structured_data')
@php
    $productImage = $product->main_image ? asset('uploads/products/' . $product->main_image) : asset('assets/images/og-image.jpg');
    $productUrl = route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $product->slug]);
@endphp
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "{{ $product->name }}",
  "description": "{{ $product->overview ?? __('main.home_meta_description') }}",
  "image": "{{ $productImage }}",
  "url": "{{ $productUrl }}",
  "brand": {
    "@type": "Brand",
    "name": "{{ $product->brand->name ?? 'White Meteors' }}"
  },
  "category": "{{ $product->category->name ?? 'Elevator' }}",
  "offers": {
    "@type": "Offer",
    "availability": "https://schema.org/InStock",
    "priceCurrency": "SAR",
    "url": "{{ $productUrl }}"
  }
}
</script>
@endpush

@push('styles')
    {{-- Google Fonts: Jost --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- SwiperJS for image gallery --}}
    {{-- Defer Swiper CSS to reduce critical path latency --}}
    <link rel="preload" href="{{ asset('assets/css/swiper-bundle.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'" data-preload-css>
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}" /></noscript>
    {{-- FontAwesome for icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    {{-- AOS (Animate on Scroll) --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/details.css') }}">
@endpush

@section('content')
<main>
  @php
    
    // LOGIC FOR: Request a Quote URL
    $quoteMessage = __('main.details_quote_message_template', ['product_name' => $product->name]);
     $quoteUrl = route('home.contact', ['locale' => app()->getLocale()]) . '?comment=' . urlencode($quoteMessage) . '#contact-form';

    // ---
     // ---
    $decodedGallery = is_array($product->gallery_images) ? $product->gallery_images : json_decode($product->gallery_images, true);
    $decoded360 = is_array($product->images_360) ? $product->images_360 : json_decode($product->images_360, true);
    $allNotes = is_array(optional($product->specifications)->notes_json) ? optional($product->specifications)->notes_json : (json_decode(optional($product->specifications)->notes_json, true) ?? []);


    // LOGIC FOR: Gallery Images
    $galleryImages = collect($decodedGallery ?? [])
        ->prepend($product->main_image)
        ->filter()
        ->unique()
        ->all();

    // LOGIC FOR: 360 View Data - Single high-quality image
    $views360 = $decoded360 ?? [];
    $first360View = null;
    $pannellumPath = null;

    // Get first valid 360 view only
    if (!empty($views360)) {
        $firstItem = $views360[0];
        $filename = is_array($firstItem) ? ($firstItem['filename'] ?? null) : $firstItem;
        
        if ($filename) {
            $filePath = public_path('uploads/products/360/' . $filename);
            if (file_exists($filePath) && is_file($filePath)) {
                $first360View = [
                    'filename' => $filename,
                    'cabin_name' => is_array($firstItem) ? ($firstItem['cabin_name'] ?? null) : null,
                    'model_number' => is_array($firstItem) ? ($firstItem['model_number'] ?? null) : null
                ];
                $pannellumPath = asset('uploads/products/360/' . $filename);
            } else {
                \Log::warning("360 panorama file not found", [
                    'product_id' => $product->id,
                    'filename' => $filename,
                    'expected_path' => $filePath
                ]);
            }
        }
    }
    $companyLogoUrl = asset('assets/images/WM_logo_transparent_cleaned@2x.png');

    // LOGIC FOR: Specifications Table (UPDATED for individual notes)
     $specs = [
        __('main.details_spec_solution') => [
            'value' => optional($product->specifications)->product_type,
            'unit' => '',
            'note_key' => 'product_type',
        ],
        __('main.details_spec_capacity') => [
            'value' => optional($product->specifications)->capacity_kg,
            'unit' => __('main.details_spec_unit_kg'),
            'note_key' => 'capacity_kg',
        ],
        __('main.details_spec_people') => [
            'value' => optional($product->specifications)->num_people,
            'unit' => '',
            'note_key' => 'num_people',
        ],
        __('main.details_spec_motor') => [
            'value' => optional($product->specifications)->motor_type,
            'unit' => '',
            'note_key' => 'motor_type',
        ],
        __('main.details_spec_speed') => [
            'value' => optional($product->specifications)->max_speed_mps,
            'unit' => __('main.details_spec_unit_ms'),
            'note_key' => 'max_speed_mps',
        ],
        __('main.details_spec_travel') => [
            'value' => optional($product->specifications)->max_travel_m,
            'unit' => 'm',
            'note_key' => 'max_travel_m',
        ],
        __('main.details_spec_pit') => [
            'value' => optional($product->specifications)->pit_depth_mm,
            'unit' => __('main.details_spec_unit_mm'),
            'note_key' => 'pit_depth_mm',
        ],
        __('main.details_spec_headroom') => [
            'value' => optional($product->specifications)->headroom_mm,
            'unit' => __('main.details_spec_unit_mm'),
            'note_key' => 'headroom_mm',
        ],
        __('main.details_spec_room') => [
            'value' => optional($product->specifications)->room_size,
            'unit' => '',
            'note_key' => 'room_size',
        ],
    ];

@endphp

    <section class="product-hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <p class="product-tagline">{{ $product->tagline }}</p>

                    <div class="meta-info">
                        @if($product->category)
                            <span class="me-4"><strong>{{ __('main.details_application') }}:</strong> {{ $product->category->name }}</span>
                        @endif
                        @if($product->brand)
                            <span><strong>{{ __('main.details_manufacturer') }}:</strong> {{ $product->brand->name }}</span>
                        @endif
                    </div>

                    <div class="hero-buttons">
                        <a href="{{ $quoteUrl }}" class="btn btn-primary"><i class="fas fa-file-invoice me-2"></i> {{ __('main.footer_link_request_quote') }}</a>
                        @if($firstDoc = $product->documents->first())
                            <a href="{{ route('shop.document.download', ['locale' => app()->getLocale(), 'document' => $firstDoc]) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-download me-2"></i> {{ __('main.details_datasheet_button') }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    @if(!empty($galleryImages))
                        <div class="gallery-container">
                            @if($pannellumPath)
                                <a href="#" class="view-360-btn-overlay" data-bs-toggle="modal" data-bs-target="#modal-360" title="{{ __('main.details_3d_view_button') }}">
                                    <i class="fas fa-cube"></i>
                                </a>
                            @endif

                            @if(count($galleryImages) > 1)
                                <div class="swiper thumbnails-swiper">
                                    <div class="swiper-wrapper">
                                        @foreach($galleryImages as $image)
                                            @php
                                                $image = trim($image);
                                                $fullPath = 'uploads/products/' . $image;
                                                $thumbPath = 'uploads/products/thumbnails/' . $image;
                                                $thumbExists = \Illuminate\Support\Facades\File::exists(public_path($thumbPath));
                                                $thumbSrc = $thumbExists ? asset($thumbPath) : asset($fullPath);
                                            @endphp
                                            <div class="swiper-slide">
                                                <img loading="lazy" decoding="async" src="{{ $thumbSrc }}" alt="Thumbnail of {{ $product->name }}" onerror="this.src='https://placehold.co/150x200/212529/ccc?text=Image'; this.onerror=null;">
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="swiper-button-next"></div><div class="swiper-button-prev"></div>
                                </div>
                            @endif
                            <div class="swiper main-image-swiper">
                                <div class="swiper-wrapper">
                                        @foreach($galleryImages as $image)
                                        @php
                                            $image = trim($image);
                                            $fullPath = 'uploads/products/' . $image;
        $thumbPath = 'uploads/products/thumbnails/' . $image;
        $thumbExists = \Illuminate\Support\Facades\File::exists(public_path($thumbPath));
        $primarySrc = $thumbExists ? asset($thumbPath) : asset($fullPath);
        $fullSrc = asset($fullPath);
        $srcset = $thumbExists
            ? $primarySrc . ' 640w, ' . $fullSrc . ' 1200w'
            : $fullSrc . ' 1200w';
                                        @endphp
                                        <div class="swiper-slide" data-bs-toggle="modal" data-bs-target="#modal-image-gallery" data-image-src="{{ $fullSrc }}">
                                            <img
                                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                                fetchpriority="{{ $loop->first ? 'high' : 'auto' }}"
                                                decoding="{{ $loop->first ? 'sync' : 'async' }}"
                                                src="{{ $primarySrc }}"
                                                srcset="{{ $srcset }}"
                                                sizes="(max-width: 767px) 90vw, 640px"
                                                alt="Image of {{ $product->name }}"
                                                onerror="this.src='https://placehold.co/600x800/212529/ccc?text=Image+Not+Available'; this.onerror=null;">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center p-5 border rounded-3 bg-light">
                            <i class="fas fa-image fa-3x text-muted"></i>
                            <p class="mt-3 mb-0">{{ __('main.details_no_gallery') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="details-section container">
        <div class="row">
            <aside class="col-lg-3 d-none d-lg-block">
                <nav class="content-sidebar" data-aos="fade-right" data-aos-duration="800">
                    <h5>{{ __('main.details_on_this_page') }}</h5>
                    <ul class="nav flex-column" id="page-nav">
                        @if(collect($specs)->pluck('value')->filter()->isNotEmpty())<li class="nav-item"><a class="nav-link" href="#section-specifications">{{ __('main.details_nav_specs') }}</a></li>@endif
                        @if(is_array($product->key_benefits_json) && count($product->key_benefits_json) > 0)<li class="nav-item"><a class="nav-link" href="#section-benefits">{{ __('main.details_nav_benefits') }}</a></li>@endif
                        @if($product->documents->isNotEmpty())<li class="nav-item"><a class="nav-link" href="#section-documents">{{ __('main.details_nav_documents') }}</a></li>@endif
                    </ul>
                </nav>
            </aside>

            <main class="col-lg-9 content-main" data-bs-spy="scroll" data-bs-target="#page-nav" data-bs-offset="150" tabindex="0">
                @if(collect(array_column($specs, 'value'))->filter()->isNotEmpty())
                    <div id="section-specifications" class="content-block" data-aos="fade-up">
                        <h2 class="content-title">{{ __('main.details_spec_title') }}</h2>
                        <div class="table-responsive">
                            <table class="table specs-table">
                                <tbody>
                                    @foreach($specs as $label => $specData)
                                        @if($specData['value'])
                                            <tr>
                                                <td>{{ $label }}</td>
                                                <td>
                                                    {{ $specData['value'] }} {{ $specData['unit'] }}
                                                    @php
                                                        $currentNote = $allNotes[$specData['note_key']] ?? null;
                                                    @endphp
                                                    @if($currentNote)
                                                        <small class="text-muted ms-2 me-2">({{ $currentNote }})</small>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if(is_array($product->key_benefits_json) && count($product->key_benefits_json) > 0)
                    <div id="section-benefits" class="content-block" data-aos="fade-up">
                        <h2 class="content-title">{{ __('main.details_nav_benefits') }}</h2>
                        <div class="row g-4">
                            @foreach($product->key_benefits_json as $benefit)
                                <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                    <div class="benefit-item">
                                        @if(!empty($benefit['icon']))
                                            <div class="icon"><i class="{{ $benefit['icon'] }}"></i></div>
                                        @endif
                                        <h4>{{ $benefit['title'] ?? '' }}</h4>
                                        <p>{{ $benefit['text'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($product->documents->isNotEmpty())
                    <div id="section-documents" class="content-block" data-aos="fade-up">
                        <h2 class="content-title">{{ __('main.details_downloads_title') }}</h2>
                        <ul class="document-list">
                            @foreach($product->documents as $doc)
                                <li class="document-item mb-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                    <a href="{{ route('shop.document.download', $doc) }}">
                                        <div class="doc-icon"><i class="fas fa-file-pdf"></i></div>
                                        <div class="doc-details">
                                            <h6 class="doc-title">{{ $doc->title }}</h6>
                                            <span class="doc-info">
                                                {{ strtoupper($doc->file_type ?? 'PDF') }}
                                                @if($doc->file_size) &middot; {{ $doc->file_size }}@endif
                                            </span>
                                        </div>
                                        <div class="ms-auto ps-3"><i class="fas fa-download text-muted"></i></div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </main>
        </div>
    </section>

    @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
    <section class="related-products-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.details_related_title') }}</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.details_related_subtitle') }}</p>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                @foreach($relatedProducts as $relatedProduct)
                @php
                    $thumbSrc = asset('uploads/products/thumbnails/' . $relatedProduct->main_image);
                    $fullSrc = asset('uploads/products/' . $relatedProduct->main_image);
                @endphp
                <div class="col" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="solution-card">
                        <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $relatedProduct->slug]) }}" class="card-image-wrapper">
                            <img
                                loading="{{ $loop->index < 2 ? 'eager' : 'lazy' }}"
                                fetchpriority="{{ $loop->index < 2 ? 'high' : 'auto' }}"
                                decoding="async"
                                src="{{ $thumbSrc }}"
                                srcset="{{ $thumbSrc }} 400w, {{ $thumbSrc }} 600w, {{ $fullSrc }} 1200w"
                                sizes="(max-width: 575px) 90vw, (max-width: 991px) 45vw, (max-width: 1399px) 30vw, 360px"
                                width="400"
                                height="600"
                                onerror="this.src='https://placehold.co/400x600/f8f9fa/ccc?text=Image+Not+Available'; this.onerror=null;"
                                alt="{{ $relatedProduct->name }}"
                                class="card-image">
                        </a>
                        <div class="card-content">
                            <p class="card-tags">
                                {{ $relatedProduct->category->name ?? __('main.shop_uncategorized') }} | {{ $relatedProduct->brand->name ?? __('main.shop_na') }}
                            </p>
                            <h5 class="card-title">
                                <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $relatedProduct->slug]) }}" class="text-decoration-none" style="color: inherit;">
                                    {{ $relatedProduct->name }}
                                </a>
                            </h5>
                            <p class="card-description">{{ Str::limit($relatedProduct->tagline, 85) }}</p>
                            <div class="card-specs">
                                <div class="spec-item" title="Max Speed"><i class="fas fa-tachometer-alt"></i><span class="spec-value">{{ optional($relatedProduct->specifications)->max_speed_mps ?? __('main.shop_na') }}</span><span class="spec-label">m/s</span></div>
                                <div class="spec-item" title="Max Capacity"><i class="fas fa-weight-hanging"></i><span class="spec-value">{{ optional($relatedProduct->specifications)->capacity_kg ?? __('main.shop_na') }}</span><span class="spec-label">kg</span></div>
                                <div class="spec-item" title="Max Stops"><i class="fas fa-building"></i><span class="spec-value">{{ optional($relatedProduct->specifications)->max_stops ?? __('main.shop_na') }}</span><span class="spec-label">{{ __('main.shop_stops') }}</span></div>
                            </div>
                            <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $relatedProduct->slug]) }}" class="btn-view-details">
                                {{ __('main.shop_view_details_button') }}
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</main>

@if($pannellumPath)
<div class="modal fade" id="modal-image-gallery" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('main.details_modal_close') }}"></button>
            </div>
            <div class="modal-body pt-0 px-3 pb-3 d-flex justify-content-center align-items-center">
                <img src="" id="modal-gallery-image" class="img-fluid" alt="{{ __('main.details_modal_enlarged_image') }}" style="max-height: 90vh; max-width: 100%;">
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-360" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title">{{ $product->name }} - {{ __('main.details_modal_3d_title') }}</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('main.details_modal_close') }}"></button>
      </div>
<div class="modal-body p-0">
    <div id="pannellum-viewer"></div>

    <div class="bottom-left-overlay">
        <img src="{{ asset('assets/images/WM_logo_transparent_cleaned@2x.png') }}" class="static-logo-overlay" alt="Company Logo" loading="lazy">
        <div class="static-info-overlay">
            </div>
    </div>
    
    <a href="{{ $quoteUrl }}" class="btn btn-primary static-button-overlay">
        <i class="fas fa-file-invoice me-2"></i> Request a Quote
    </a>
</div>
  </div>
  </div>
</div>
@endif
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isMobile = window.matchMedia('(max-width: 767.98px)').matches;
    const cabinLabel = "{{ __('main.details_modal_3d_cabin') }}";
    const modelLabel = "{{ __('main.details_modal_3d_model') }}";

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
        const existing = document.getElementById(id);
        if (existing) {
            if (existing.hasAttribute('data-loaded')) {
                return Promise.resolve();
            }
            return new Promise((resolve, reject) => {
                existing.addEventListener('load', resolve, { once: true });
                existing.addEventListener('error', reject, { once: true });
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

    const loadSwiperAssets = () => Promise.all([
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
    ]);

    const loadPannellumAssets = () => Promise.all([
        ensureStylesheet('pannellum-css', 'https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css').catch(console.warn),
        ensureScript('pannellum-js', 'https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js')
    ]);

    const loadAOSScript = () => ensureScript('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js')
        .then(() => {
            if (window.AOS) {
                window.AOS.init({
                    duration: isMobile ? 450 : 850,
                    once: true,
                    offset: isMobile ? 60 : 110,
                    delay: isMobile ? 0 : 150,
                    easing: 'ease-out'
                });
            }
        })
        .catch(err => console.warn('AOS failed to load:', err));

    const initAOSIfNeeded = () => {
        const aosElements = document.querySelectorAll('[data-aos]');
        if (!aosElements.length) return;

        if (isMobile) {
            setTimeout(loadAOSScript, 1200);
        } else if ('requestIdleCallback' in window) {
            window.requestIdleCallback(loadAOSScript, { timeout: 1500 });
        } else {
            setTimeout(loadAOSScript, 800);
        }
    };

    const initializeScrollSpy = () => {
        if (typeof bootstrap !== 'undefined') {
            new bootstrap.ScrollSpy(document.body, { target: '#page-nav' });
        }
    };

    let swipersInitialized = false;
    const initGallerySwipers = () => {
        if (swipersInitialized) return;

        loadSwiperAssets()
            .then(() => {
                if (typeof Swiper === 'undefined') return;

                const thumbsConfig = {
                    direction: window.innerWidth < 768 ? 'horizontal' : 'vertical',
                    spaceBetween: 10,
                    slidesPerView: 'auto',
                    watchSlidesProgress: true,
                    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
                };

                const thumbnailsSwiper = new Swiper('.thumbnails-swiper', thumbsConfig);

                const mainImageSwiper = new Swiper('.main-image-swiper', {
                    spaceBetween: 10,
                    effect: 'fade',
                    fadeEffect: { crossFade: true },
                    allowTouchMove: window.innerWidth < 768,
                    thumbs: { swiper: thumbnailsSwiper }
                });

                window.addEventListener('resize', () => {
                    const direction = window.innerWidth < 768 ? 'horizontal' : 'vertical';
                    if (thumbnailsSwiper.params.direction !== direction) {
                        thumbnailsSwiper.changeDirection(direction);
                    }
                    mainImageSwiper.allowTouchMove = window.innerWidth < 768;
                });

                swipersInitialized = true;
            })
            .catch(err => console.warn('Swiper failed to load:', err));
    };

    const observeGallery = () => {
        const galleryContainer = document.querySelector('.gallery-container');
        if (!galleryContainer) return;

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    initGallerySwipers();
                    obs.disconnect();
                }
            });
        }, { rootMargin: '0px 0px 200px 0px' });

        observer.observe(galleryContainer);
        setTimeout(initGallerySwipers, isMobile ? 2500 : 1200);
    };

    const setupImageModal = () => {
        const imageGalleryModal = document.getElementById('modal-image-gallery');
        if (!imageGalleryModal) return;

        imageGalleryModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const imageUrl = button?.getAttribute('data-image-src');
            const modalImage = document.getElementById('modal-gallery-image');
            if (modalImage && imageUrl) {
                modalImage.src = imageUrl;
            }
        });

        imageGalleryModal.addEventListener('hidden.bs.modal', function () {
            const modalImage = document.getElementById('modal-gallery-image');
            if (modalImage) {
                modalImage.src = '';
            }
        });
    };

    const setupPannellumModal = () => {
        const modal360 = document.getElementById('modal-360');
        if (!modal360) return;

        const infoOverlay = modal360.querySelector('.static-info-overlay');
        const viewerContainer = document.getElementById('pannellum-viewer');
        let pannellumViewer = null;
        let isInitializing = false;

        modal360.addEventListener('shown.bs.modal', function () {
            @if($first360View)
                if (isInitializing) {
                    console.warn("Panorama initialization already in progress");
                    return;
                }
                if (!viewerContainer) {
                    console.error("Pannellum container not found!");
                    return;
                }

                isInitializing = true;

                // Destroy existing viewer if any
                if (pannellumViewer) {
                    try {
                        pannellumViewer.destroy();
                    } catch (e) {
                        console.warn("Error destroying existing viewer:", e);
                    }
                    pannellumViewer = null;
                }

                // Show loading state
                viewerContainer.innerHTML = `
                    <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;text-align:center;">
                        <div>
                            <div class="spinner-border text-light mb-3" role="status" style="width:3rem;height:3rem;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p>Loading 360° panorama...</p>
                        </div>
                    </div>
                `;

                // Update info overlay
                if (infoOverlay) {
                    infoOverlay.innerHTML = `
                        <div><span class="info-label">${cabinLabel}:</span> {{ addslashes($first360View['cabin_name'] ?? __('main.shop_na')) }}</div>
                        <div><span class="info-label">${modelLabel}:</span> {{ addslashes($first360View['model_number'] ?? __('main.shop_na')) }}</div>
                    `;
                }

                const panoramaUrl = "{{ $pannellumPath }}";

                const bootViewer = () => {
                    const rect = viewerContainer.getBoundingClientRect();
                    if (rect.width === 0 || rect.height === 0) {
                        setTimeout(bootViewer, 120);
                        return;
                    }

                    fetch(panoramaUrl, { method: 'HEAD' })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                            }

                            viewerContainer.innerHTML = '';
                            let loadTimeout;

                            try {
                                pannellumViewer = pannellum.viewer('pannellum-viewer', {
                                    type: 'equirectangular',
                                    panorama: panoramaUrl,
                                    autoLoad: true,
                                    autoRotate: -2,
                                    showControls: true,
                                    autoResize: true,
                                    hfov: 100,
                                    minHfov: 50,
                                    maxHfov: 120,
                                    backgroundColor: [0, 0, 0],
                                    dynamic: false,
                                    showZoomCtrl: true,
                                    showFullscreenCtrl: true,
                                    mouseZoom: true,
                                    crossOrigin: 'anonymous',
                                    loadTimeout: 300000,
                                    // Enhanced quality settings for high-resolution images
                                    haov: 360,
                                    vaov: 180,
                                    pitch: 0,
                                    yaw: 0,
                                    onError: function(err) {
                                        if (loadTimeout) {
                                            clearTimeout(loadTimeout);
                                            loadTimeout = null;
                                        }
                                        console.error("Pannellum loading error:", err);
                                        isInitializing = false;
                                        const errorMsg = err && err.message ? err.message : 'Unknown error';
                                        viewerContainer.innerHTML = `
                                            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;text-align:center;padding:20px;">
                                                <div>
                                                    <i class="fas fa-exclamation-triangle" style="font-size:48px;margin-bottom:15px;"></i>
                                                    <h4>Failed to load 360° image</h4>
                                                    <p style="font-size:14px;opacity:0.8;">${errorMsg}</p>
                                                    <p style="font-size:12px;opacity:0.6;margin-top:10px;">
                                                        <strong>Important:</strong> Image must be equirectangular with a 2:1 aspect ratio (e.g., 6000x3000px).
                                                    </p>
                                                </div>
                                            </div>
                                        `;
                                    },
                                    onLoad: function() {
                                        if (loadTimeout) {
                                            clearTimeout(loadTimeout);
                                            loadTimeout = null;
                                        }
                                        isInitializing = false;
                                        // 360° panorama loaded successfully
                                    },
                                    onScenechangeFadeDone: function() {
                                        if (loadTimeout) {
                                            clearTimeout(loadTimeout);
                                            loadTimeout = null;
                                        }
                                        isInitializing = false;
                                    }
                                });

                                loadTimeout = setTimeout(function() {
                                    if (isInitializing) {
                                        console.error("Panorama loading timeout after 10 minutes");
                                        isInitializing = false;
                                        if (pannellumViewer) {
                                            try {
                                                pannellumViewer.destroy();
                                            } catch (e) {
                                                console.warn("Error destroying viewer on timeout:", e);
                                            }
                                            pannellumViewer = null;
                                        }
                                        viewerContainer.innerHTML = `
                                            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;text-align:center;padding:20px;">
                                                <div>
                                                    <i class="fas fa-clock" style="font-size:48px;margin-bottom:15px;"></i>
                                                    <h4>Loading Timeout</h4>
                                                    <p style="font-size:14px;opacity:0.8;">The panorama image took too long to load.</p>
                                                    <p style="font-size:12px;opacity:0.6;margin-top:10px;">Please check your internet connection and try again.</p>
                                                </div>
                                            </div>
                                        `;
                                    }
                                }, 600000);
                            } catch (e) {
                                if (loadTimeout) {
                                    clearTimeout(loadTimeout);
                                    loadTimeout = null;
                                }
                                console.error("Error initializing Pannellum:", e);
                                isInitializing = false;
                                viewerContainer.innerHTML = `
                                    <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;text-align:center;padding:20px;">
                                        <div>
                                            <i class="fas fa-exclamation-triangle" style="font-size:48px;margin-bottom:15px;"></i>
                                            <h4>Error initializing viewer</h4>
                                            <p style="font-size:14px;opacity:0.8;">${e.message}</p>
                                        </div>
                                    </div>
                                `;
                            }
                        })
                        .catch(error => {
                            console.error("Failed to verify image accessibility:", error);
                            isInitializing = false;
                            viewerContainer.innerHTML = `
                                <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;text-align:center;padding:20px;">
                                    <div>
                                        <i class="fas fa-exclamation-triangle" style="font-size:48px;margin-bottom:15px;"></i>
                                        <h4>Image not accessible</h4>
                                        <p style="font-size:14px;opacity:0.8;">Unable to verify image accessibility.</p>
                                        <p style="font-size:12px;opacity:0.6;margin-top:10px;word-break:break-all;">${panoramaUrl}</p>
                                    </div>
                                </div>
                            `;
                        });
                };

                loadPannellumAssets()
                    .then(() => setTimeout(bootViewer, 320))
                    .catch(err => {
                        console.error('Failed to load Pannellum assets:', err);
                        viewerContainer.innerHTML = `
                            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#fff;text-align:center;padding:20px;">
                                <div>
                                    <i class="fas fa-exclamation-triangle" style="font-size:48px;margin-bottom:15px;"></i>
                                    <h4>Viewer assets unavailable</h4>
                                    <p style="font-size:14px;opacity:0.8;">Unable to load 360° viewer.</p>
                                </div>
                            </div>
                        `;
                        isInitializing = false;
                    });
            @endif
        });

        modal360.addEventListener('hidden.bs.modal', function () {
            isInitializing = false;
            if (pannellumViewer) {
                try {
                    pannellumViewer.destroy();
                } catch (e) {
                    console.warn("Error destroying viewer:", e);
                }
                pannellumViewer = null;
            }
            if (viewerContainer) {
                viewerContainer.innerHTML = '';
            }
        });
    };

    initAOSIfNeeded();
    observeGallery();
    setupImageModal();
    setupPannellumModal();
    initializeScrollSpy();
});
</script>
@endpush