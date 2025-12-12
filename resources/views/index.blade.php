@extends('layouts.app')

@section('title', __('main.home_meta_title'))
@section('meta_description', __('main.home_meta_description'))

{{-- Structured Data (JSON-LD) - v2.0 --}}
@push('structured_data')
@php
    $schemaPhone = $locationSetting && $locationSetting->phone
        ? preg_replace('/[^0-9+]/', '', $locationSetting->phone)
        : '+966599983855';
    $schemaEmail = $locationSetting && $locationSetting->email
        ? $locationSetting->email
        : 'INFO@WMELEVATORS.COM';
@endphp
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "{{ __('main.company_name') }}",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('assets/images/w_logo_small.png') }}",
  "description": "{{ __('main.home_meta_description') }}",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "{{ $locationSetting && $locationSetting->address_en ? strip_tags($locationSetting->address_en) : 'King Abdul Aziz Road, Al Masif District' }}",
    "addressLocality": "Riyadh",
    "postalCode": "13213",
    "addressCountry": "SA"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "contactType": "Customer Service",
    "telephone": "{{ $schemaPhone }}",
    "email": "{{ $schemaEmail }}",
    "areaServed": "SA",
    "availableLanguage": ["en", "ar"]
  }
}
</script>
@endpush

@push('styles')
    <link rel="preload" href="{{ asset('assets/css/home.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'" data-preload-css>
    <noscript><link rel="stylesheet" href="{{ asset('assets/css/home.css') }}"></noscript>
@endpush

@section('content')
<main>

<section id="hero-new">
    <picture class="hero-background">
        @php
            $heroImage = asset('assets/images/hero-background-riyadh.webp'); // Default image
            if (isset($heroSetting) && $heroSetting && !empty($heroSetting->background_image)) {
                // Use the image from database directly - Laravel's asset() will handle the symlink
                $heroImage = asset('storage/' . $heroSetting->background_image);
            }
        @endphp
        <img
            src="{{ $heroImage }}"
            alt="{{ __('main.company_name') }} - {{ __('main.home_hero_slogan') }}"
            loading="eager"
            fetchpriority="high"
            decoding="async"
            width="1920"
            height="960"
            onerror="this.src='{{ asset('assets/images/hero-background-riyadh.webp') }}'"
        >
    </picture>
    <div id="particles-js"></div>
    <div class="hero-content-new">
        
        <h1 class="hero-company-name">
            <img src="{{ asset('assets/images/w_logo_small.png') }}" alt="W" class="hero-logo-part" width="60" height="60" loading="eager" fetchpriority="high" decoding="sync">hite
            <span class="name-spacer"></span>
            <img src="{{ asset('assets/images/m_logo_small.png') }}" alt="M" class="hero-logo-part" width="60" height="60" loading="eager" fetchpriority="high" decoding="sync">eteors
        </h1>

        <p class="hero-main-slogan">{{ $heroSetting && $heroSetting->slogan_en ? (app()->getLocale() == 'ar' ? $heroSetting->slogan_ar : $heroSetting->slogan_en) : __('main.home_hero_slogan') }}</p>
        <p class="hero-sub-slogan">{{ $heroSetting && $heroSetting->sub_slogan_en ? (app()->getLocale() == 'ar' ? $heroSetting->sub_slogan_ar : $heroSetting->sub_slogan_en) : __('main.home_hero_sub_slogan') }}</p>
        <a href="{{ $heroSetting && $heroSetting->button_link ? $heroSetting->button_link : '#why-choose-us' }}" class="btn hero-cta-button" id="hero-cta-button">{{ $heroSetting && $heroSetting->button_text_en ? (app()->getLocale() == 'ar' ? $heroSetting->button_text_ar : $heroSetting->button_text_en) : __('main.home_hero_button') }}</a>
    </div>
    <div class="scroll-down-indicator">
        <a href="#why-choose-us" aria-label="{{ __('main.home_hero_scroll') }}" id="scroll-down-link">
            <i class="fas fa-chevron-down"></i>
        </a>
    </div>
    </section>
   {{--   <section id="core-values" class="core-values-section">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="value-item">
                        <div class="icon"><i class="fas fa-shield-alt"></i></div>
                        <h3>{{ __('main.home_values_safety_title') }}</h3>
                        <p>{{ __('main.home_values_safety_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="value-item">
                        <div class="icon"><i class="fas fa-lightbulb"></i></div>
                        <h3>{{ __('main.home_values_innovation_title') }}</h3>
                        <p>{{ __('main.home_values_innovation_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="value-item">
                        <div class="icon"><i class="fas fa-gem"></i></div>
                        <h3>{{ __('main.home_values_quality_title') }}</h3>
                        <p>{{ __('main.home_values_quality_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
 --}} 
 
    <section id="why-choose-us" class="why-choose-us-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.home_why_choose_title') }}</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_why_choose_subtitle') }}</p>
            <div class="row g-4">
                @if($whyChooseItems && $whyChooseItems->count() > 0)
                    @foreach($whyChooseItems as $index => $item)
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ 200 + ($index * 100) }}">
                        <div class="why-item">
                            <div class="why-icon"><i class="{{ $item->icon }}"></i></div>
                            <h4>{{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}</h4>
                            <p>{{ app()->getLocale() == 'ar' ? $item->description_ar : $item->description_en }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Fallback to default static content --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-award"></i></div>
                        <h4>{{ __('main.home_why_experience_title') }}</h4>
                        <p>{{ __('main.home_why_experience_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-globe"></i></div>
                        <h4>{{ __('main.home_why_brands_title') }}</h4>
                        <p>{{ __('main.home_why_brands_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-headset"></i></div>
                        <h4>{{ __('main.home_why_service_title') }}</h4>
                        <p>{{ __('main.home_why_service_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-certificate"></i></div>
                        <h4>{{ __('main.home_why_certified_title') }}</h4>
                        <p>{{ __('main.home_why_certified_desc') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

   <section class="markets-section">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">{{ __('main.home_markets_title') }}</h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_markets_subtitle') }}</p>

        <div class="row g-4 d-none d-lg-flex">
            @foreach ($categories as $category)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 200 + ($loop->index * 100) }}">
<a href="{{ route('shop.index', ['locale' => app()->getLocale(), 'categories' => $category->id]) }}" class="market-card">
                    <img src="{{ asset('uploads/categories/' . $category->image) }}" onerror="this.src='https://placehold.co/600x800/212529/ccc?text=Market'" alt="{{ $category->name }}" class="card-bg-image">
                    <div class="card-content">
                        <h3 class="card-title">{{ $category->name }}</h3>
                        <span class="card-link">{{ __('main.home_markets_view_button') }} <i class="fas fa-long-arrow-alt-right"></i></span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="swiper markets-swiper d-lg-none">
            <div class="swiper-wrapper">
                @foreach ($categories as $category)
                <div class="swiper-slide">
<a href="{{ route('shop.index', ['locale' => app()->getLocale(), 'categories' => $category->id]) }}" class="market-card">
                        <img src="{{ asset('uploads/categories/' . $category->image) }}" onerror="this.src='https://placehold.co/600x800/212529/ccc?text=Market'" alt="{{ $category->name }}" class="card-bg-image">
                        <div class="card-content">
                            <h3 class="card-title">{{ $category->name }}</h3>
                            <span class="card-link">{{ __('main.home_markets_view_button') }} <i class="fas fa-long-arrow-alt-right"></i></span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            <div class="swiper-scrollbar"></div>
        </div>
        </div>
    </section>

    <section class="services-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.home_services_title') }}</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_services_subtitle') }}</p>
            <div class="row g-4">
                @if($serviceItems && $serviceItems->count() > 0)
                    @foreach($serviceItems as $index => $item)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 200 + ($index * 100) }}">
                        <div class="service-item">
                            <div class="service-icon"><i class="{{ $item->icon }}"></i></div>
                            <h4>{{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}</h4>
                            <p>{{ app()->getLocale() == 'ar' ? $item->description_ar : $item->description_en }}</p>
                            <a href="{{ $item->link ?? route('services.page', ['locale' => app()->getLocale(), 'slug' => $item->slug]) }}" class="service-link">{{ __('main.home_service_view_button') }} <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Fallback to default static content --}}
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-item">
                        <div class="service-icon"><i class="fas fa-wrench"></i></div>
                        <h4>{{ __('main.home_service_repair_title') }}</h4>
                        <p>{{ __('main.home_service_repair_desc') }}</p>
                        <a href="{{ route('services.page', ['locale' => app()->getLocale(), 'slug' => 'repair']) }}" class="service-link">{{ __('main.home_service_view_button') }} <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-item">
                        <div class="service-icon"><i class="fas fa-tools"></i></div>
                        <h4>{{ __('main.home_service_maintenance_title') }}</h4>
                        <p>{{ __('main.home_service_maintenance_desc') }}</p>
                        <a href="{{ route('services.page', ['locale' => app()->getLocale(), 'slug' => 'preventive-maintenance']) }}" class="service-link">{{ __('main.home_service_view_button') }} <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-item">
                        <div class="service-icon"><i class="fas fa-arrow-up"></i></div>
                        <h4>{{ __('main.home_service_installation_title') }}</h4>
                        <p>{{ __('main.home_service_installation_desc') }}</p>
                        <a href="{{ route('services.page', ['locale' => app()->getLocale(), 'slug' => 'new-installations']) }}" class="service-link">{{ __('main.home_service_view_button') }} <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

   @if($homeProducts && $homeProducts->count() > 0)
   <section class="products-section" id="products">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">{{ __('main.home_featured_title') }}</h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_featured_subtitle') }}</p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 d-none d-lg-flex">
            @foreach ($homeProducts as $product)
            @php
                $thumbSrc = asset('uploads/products/thumbnails/' . $product->main_image);
                $fullSrc = asset('uploads/products/' . $product->main_image);
            @endphp
            <div class="col" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                <div class="solution-card">
                    <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $product->slug]) }}" class="card-image-wrapper">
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
                            alt="{{ $product->name }}"
                            class="card-image">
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
            @endforeach
        </div>
        <div class="swiper products-swiper d-lg-none">
            <div class="swiper-wrapper">
                @foreach ($homeProducts as $product)
                @php
                    $thumbSrc = asset('uploads/products/thumbnails/' . $product->main_image);
                    $fullSrc = asset('uploads/products/' . $product->main_image);
                @endphp
                <div class="swiper-slide">
                    <div class="solution-card">
                        <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $product->slug]) }}" class="card-image-wrapper">
                            <img
                                loading="lazy"
                                decoding="async"
                                src="{{ $thumbSrc }}"
                                srcset="{{ $thumbSrc }} 600w, {{ $fullSrc }} 1200w"
                                sizes="(max-width: 767px) 80vw, 360px"
                                width="400"
                                height="600"
                                onerror="this.src='https://placehold.co/400x600/f8f9fa/ccc?text=Image+Not+Available'; this.onerror=null;"
                                alt="{{ $product->name }}"
                                class="card-image">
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
                            <a href="{{ route('shop.product.details', ['locale' => app()->getLocale(), 'product_slug' => $product->slug]) }}" class="btn-view-details">
                                {{ __('main.shop_view_details_button') }}
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-scrollbar"></div>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
           <a href="{{ route('shop.index', ['locale' => app()->getLocale()]) }}" class="btn btn-primary">{{ __('main.home_featured_all_button') }}</a>
        </div>
    </div>
</section>
   @endif

<section class="testimonials-section">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">{{ __('main.home_testimonials_title') }}</h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_testimonials_subtitle') }}</p>
        <div class="row g-4">
            @if($testimonials && $testimonials->count() > 0)
                @foreach($testimonials as $index => $testimonial)
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="{{ 200 + ($index * 100) }}">
                    <div class="testimonial-card">
                        <div class="testimonial-logo" style="display: flex; justify-content: center;">
                            <img
                                src="{{ asset('storage/' . $testimonial->logo_image) }}"
                                alt="{{ app()->getLocale() == 'ar' ? $testimonial->author_name_ar : $testimonial->author_name_en }} Logo"
                                width="260"
                                height="260"
                                loading="lazy"
                                decoding="async"
                                onerror="this.src='https://placehold.co/260x260/f8f9fa/ccc?text=Logo'"
                            >
                        </div>
                        <p class="testimonial-quote">"{{ app()->getLocale() == 'ar' ? $testimonial->quote_ar : $testimonial->quote_en }}"</p>
                        <div class="testimonial-author">
                            <h5 class="author-name">{{ app()->getLocale() == 'ar' ? $testimonial->author_name_ar : $testimonial->author_name_en }}</h5>
                            <span class="author-title">{{ app()->getLocale() == 'ar' ? $testimonial->author_title_ar : $testimonial->author_title_en }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                {{-- Fallback to default static content --}}
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card">
                    <div class="testimonial-logo" style="display: flex; justify-content: center;">
                        <img
                            src="{{ asset('uploads/testimonials/kayan-construction-logo-optimized.png') }}"
                            alt="Kayan Construction Logo"
                            width="260"
                            height="260"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <p class="testimonial-quote">"{{ __('main.home_testimonial_1_quote') }}"</p>
                    <div class="testimonial-author">
                        <h5 class="author-name">{{ __('main.home_testimonial_1_name') }}</h5>
                        <span class="author-title">{{ __('main.home_testimonial_1_title') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="testimonial-card">
                    <div class="testimonial-logo" style="display: flex; justify-content: center;">
                        <img
                            src="{{ asset('uploads/testimonials/modern-edge-designs-logo.webp') }}"
                            alt="Modern Edge Designs Logo"
                            width="260"
                            height="260"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <p class="testimonial-quote">"{{ __('main.home_testimonial_2_quote') }}"</p>
                    <div class="testimonial-author">
                        <h5 class="author-name">{{ __('main.home_testimonial_2_name') }}</h5>
                        <span class="author-title">{{ __('main.home_testimonial_2_title') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="testimonial-card">
                    <div class="testimonial-logo" style="display: flex; justify-content: center;">
                       <img
                           src="{{ asset('uploads/testimonials/grand-plaza-hotel-logo.webp') }}"
                           alt="The Grand Plaza Hotel Logo"
                           width="260"
                           height="260"
                           loading="lazy"
                           decoding="async"
                       >
                    </div>
                    <p class="testimonial-quote">"{{ __('main.home_testimonial_3_quote') }}"</p>
                    <div class="testimonial-author">
                        <h5 class="author-name">{{ __('main.home_testimonial_3_name') }}</h5>
                        <span class="author-title">{{ __('main.home_testimonial_3_title') }}</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

    <section class="brand-carousel-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.home_brands_title') }}</h2>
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
    
    <section id="showcase-slider">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.home_showcase_title') }}</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_showcase_subtitle') }}</p>
            <div class="showcase-swiper-wrapper" style="position: relative;">
                <div class="swiper showcase-swiper" data-aos="fade-up" data-aos-delay="200">
                    <div class="swiper-wrapper">
                        @foreach ($slides as $slide)
                            <div class="swiper-slide">
                                <img
                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                    fetchpriority="{{ $loop->first ? 'high' : 'low' }}"
                                    src="{{ asset('uploads/slides/' . $slide->image) }}"
                                    alt="{{ $slide->title }}"
                                    class="slide-image"
                                    decoding="{{ $loop->first ? 'sync' : 'async' }}"
                                    width="1600"
                                    height="900"
                                >
                                <div class="slide-overlay"></div>
                                <div class="slide-text">
                                    <span class="tagline animate__animated">{{ $slide->tagline }}</span>
                                    <h2 class="animate__animated">{!! $slide->title !!}</h2>
                                    <a href="{{ $slide->link }}" class="btn btn-slide animate__animated">{{ __('main.home_showcase_button') }}</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-button-prev swiper-nav-button"><i class="fas fa-chevron-left"></i></div>
                <div class="swiper-button-next swiper-nav-button"><i class="fas fa-chevron-right"></i></div>
            </div>
        </div>
    </section>
    
   <section class="news-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.home_news_title') }}</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_news_subtitle') }}</p>
            <div class="row g-4">
                @if($newsItems && $newsItems->count() > 0)
                    @foreach($newsItems as $index => $news)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 200 + ($index * 100) }}">
                        <div class="blog-card">
                            <a href="{{ $news->link ?? '#' }}" class="blog-card-img-wrapper">
                                <img src="{{ asset('storage/' . $news->image) }}" loading="lazy" alt="{{ app()->getLocale() == 'ar' ? $news->title_ar : $news->title_en }}" onerror="this.src='https://placehold.co/600x400/f8f9fa/ccc?text=News'">
                            </a>
                            <div class="blog-card-content">
                                <div class="blog-card-meta">
                                    <a href="{{ $news->link ?? '#' }}" class="blog-card-category">{{ app()->getLocale() == 'ar' ? $news->category_ar : $news->category_en }}</a>
                                    <span class="blog-card-date">{{ $news->date->format('F d, Y') }}</span>
                                </div>
                                <h4 class="blog-card-title"><a href="{{ $news->link ?? '#' }}">{{ app()->getLocale() == 'ar' ? $news->title_ar : $news->title_en }}</a></h4>
                                <p class="blog-card-excerpt">{{ app()->getLocale() == 'ar' ? $news->excerpt_ar : $news->excerpt_en }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Fallback to default static content --}}
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="blog-card">
                        <a href="#" class="blog-card-img-wrapper">
                            <img src="{{ asset('uploads/blog/smart-iot-elevator.webp') }}" loading="lazy" alt="A person interacting with a futuristic elevator control panel">
                        </a>
                        <div class="blog-card-content">
                            <div class="blog-card-meta">
                                <a href="#" class="blog-card-category">{{ __('main.home_news_1_category') }}</a>
                                <span class="blog-card-date">{{ __('main.home_news_1_date') }}</span>
                            </div>
                            <h4 class="blog-card-title"><a href="#">{{ __('main.home_news_1_title') }}</a></h4>
                            <p class="blog-card-excerpt">{{ __('main.home_news_1_excerpt') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="blog-card">
                        <a href="#" class="blog-card-img-wrapper">
                            <img src="{{ asset('uploads/blog/elevator-safety-regulations.webp') }}" loading="lazy" alt="An engineer inspecting elevator mechanics with a tablet">
                        </a>
                        <div class="blog-card-content">
                            <div class="blog-card-meta">
                                <a href="#" class="blog-card-category">{{ __('main.home_news_2_category') }}</a>
                                <span class="blog-card-date">{{ __('main.home_news_2_date') }}</span>
                            </div>
                            <h4 class="blog-card-title"><a href="#">{{ __('main.home_news_2_title') }}</a></h4>
                            <p class="blog-card-excerpt">{{ __('main.home_news_2_excerpt') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="blog-card">
                        <a href="#" class="blog-card-img-wrapper">
                            <img src="{{ asset('uploads/blog/project-spotlight-panoramic-elevator.webp') }}" loading="lazy" alt="A stunning panoramic glass elevator in a luxury hotel lobby">
                        </a>
                        <div class="blog-card-content">
                            <div class="blog-card-meta">
                                <a href="#" class="blog-card-category">{{ __('main.home_news_3_category') }}</a>
                                <span class="blog-card-date">{{ __('main.home_news_3_date') }}</span>
                            </div>
                            <h4 class="blog-card-title"><a href="#">{{ __('main.home_news_3_title') }}</a></h4>
                            <p class="blog-card-excerpt">{{ __('main.home_news_3_excerpt') }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
<section class="location-section">
    <div class="container">
        <div class="row g-0 align-items-center location-card-redesigned" data-aos="fade-up">

            <div class="col-lg-6">
                <div class="location-map-wrapper-redesigned">
                    @php
                        $mapLink = $locationSetting && $locationSetting->google_maps_link 
                            ? $locationSetting->google_maps_link 
                            : 'https://www.google.com/maps/search/?api=1&query=المملكة+العربية+السعودية+الرياض+حي+الأندلس+شارع+خالد+بن+الوليد+تقاطع+آل+مفيرج';
                        $mapEmbed = $locationSetting && $locationSetting->map_latitude && $locationSetting->map_longitude
                            ? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3623.123456789!2d' . $locationSetting->map_longitude . '!3d' . $locationSetting->map_latitude . '!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2efd9f5a2b1f9b%3A0x7d0e0f8f1c8a1e9c!2sKing%20Abdul%20Aziz%20Road%2C%20Al%20Masif%20District%2C%20Riyadh%2013213!5e0!3m2!1sen!2ssa!4v1719522293000!5m2!1sen!2ssa&z=15'
                            : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3623.123456789!2d46.7765479!3d24.7438695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2efd9f5a2b1f9b%3A0x7d0e0f8f1c8a1e9c!2sKing%20Abdul%20Aziz%20Road%2C%20Al%20Masif%20District%2C%20Riyadh%2013213!5e0!3m2!1sen!2ssa!4v1719522293000!5m2!1sen!2ssa&z=15';
                    @endphp
                    <a href="{{ $mapLink }}" target="_blank" class="map-click-overlay" aria-label="Open location in Google Maps">
                        <iframe 
                            src="{{ $mapEmbed }}" 
                            style="border:0;filter:grayscale(20%) contrast(1.1);" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade" 
                            title="White Meteors Elevators Location">
                        </iframe>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="location-details">
                    <h2 class="section-title-left">{{ __('main.home_location_title') }}</h2>
                    <p class="section-subtitle-left">{{ __('main.home_location_subtitle') }}</p>

                    <ul class="contact-info-list">
                        <li>
                            <i class="fas fa-map-marker-alt @if(app()->getLocale() == 'ar') ms-3 @else me-3 @endif"></i>
                            <div>
                                <strong>{{ __('main.home_location_address_label') }}:</strong>
                                <span>{!! $locationSetting && $locationSetting->address_en ? (app()->getLocale() == 'ar' ? $locationSetting->address_ar : $locationSetting->address_en) : __('main.home_location_address_text') !!}</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt @if(app()->getLocale() == 'ar') ms-3 @else me-3 @endif"></i>
                            <div>
                                <strong>{{ __('main.home_location_phone_label') }}:</strong>
                                <a href="https://wa.me/{{ str_replace([' ', '+', '-'], '', $locationSetting->phone ?? '+966 59 998 3855') }}" target="_blank" style="color: inherit; text-decoration: none;"><span dir="ltr">{{ $locationSetting->phone ?? '+966 59 998 3855' }}</span></a>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-envelope @if(app()->getLocale() == 'ar') ms-3 @else me-3 @endif"></i>
                            <div>
                                <strong>{{ __('main.home_location_email_label') }}:</strong>
                                <span dir="ltr">{{ $locationSetting->email ?? 'INFO@WMELEVATORS.COM' }}</span>
                            </div>
                        </li>
                    </ul>

                    @php
                        $directionsLink = $locationSetting && $locationSetting->map_latitude && $locationSetting->map_longitude
                            ? 'https://www.google.com/maps/dir/?api=1&destination=' . $locationSetting->map_latitude . ',' . $locationSetting->map_longitude
                            : 'https://www.google.com/maps/dir/?api=1&destination=24.743869587294753,46.77654790471552';
                    @endphp
                    <a href="{{ $directionsLink }}" target="_blank" class="btn btn-primary mt-4">{{ __('main.home_location_button') }}</a>
                </div>
            </div>

        </div>
    </div>
</section>
    <section class="stats-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">{{ __('main.home_stats_title') }}</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.home_stats_subtitle') }}</p>
            <div class="row text-center">
                @if($statsItems && $statsItems->count() > 0)
                    @foreach($statsItems as $index => $stat)
                    <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="{{ 200 + ($index * 100) }}">
                        <div class="stat-item">
                            <span class="stat-number" data-target="{{ $stat->value }}">0</span>{{ $stat->suffix }}
                            <h4 class="stat-title">{{ app()->getLocale() == 'ar' ? $stat->title_ar : $stat->title_en }}</h4>
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Fallback to default static content --}}
                <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <span class="stat-number" data-target="1500">0</span>+
                        <h4 class="stat-title">{{ __('main.home_stats_1_title') }}</h4>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <span class="stat-number" data-target="10">0</span>+
                        <h4 class="stat-title">{{ __('main.home_stats_2_title') }}</h4>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item">
                        <span class="stat-number" data-target="99">0</span>%
                        <h4 class="stat-title">{{ __('main.home_stats_3_title') }}</h4>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <section class="cta-section">
        <img
            src="{{ $ctaSetting && $ctaSetting->background_image ? asset('storage/' . $ctaSetting->background_image) : asset('assets/images/cta-business.jpg') }}"
            srcset="{{ $ctaSetting && $ctaSetting->background_image ? asset('storage/' . $ctaSetting->background_image) : asset('assets/images/cta-business.jpg') }} 1200w"
            sizes="(max-width: 767px) 100vw, 1200px"
            class="cta-bg"
            alt="Business meeting"
            loading="lazy"
            decoding="async">
        <div class="cta-overlay"></div>
        <div class="container cta-content" data-aos="zoom-in">
            <h2 class="section-title">{{ $ctaSetting && $ctaSetting->title_en ? (app()->getLocale() == 'ar' ? $ctaSetting->title_ar : $ctaSetting->title_en) : __('main.home_cta_title') }}</h2>
            <p class="section-subtitle">{{ $ctaSetting && $ctaSetting->subtitle_en ? (app()->getLocale() == 'ar' ? $ctaSetting->subtitle_ar : $ctaSetting->subtitle_en) : __('main.home_cta_subtitle') }}</p>
            <a href="{{ $ctaSetting && $ctaSetting->button_link ? $ctaSetting->button_link : route('home.contact', ['locale' => app()->getLocale()]) }}" class="btn btn-lg btn-cta">{{ $ctaSetting && $ctaSetting->button_text_en ? (app()->getLocale() == 'ar' ? $ctaSetting->button_text_ar : $ctaSetting->button_text_en) : __('main.home_cta_button') }}</a>
        </div>
    </section>

</main>

<a id="back-to-top" href="#hero-new"><i class="fas fa-arrow-up"></i></a>
@endsection

@push('scripts')
{{-- All scripts remain the same, no changes needed here --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isMobile = window.matchMedia('(max-width: 767.98px)').matches;

    const ensureStylesheet = (id, href) => {
        if (document.querySelector(`link[data-asset-id=\"${id}\"]`)) {
            return Promise.resolve();
        }
        return new Promise((resolve, reject) => {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = href;
            link.dataset.assetId = id;
            link.onload = () => resolve();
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

    const ensureSwiperAssets = () => {
        // Defer Swiper CSS loading to reduce critical path latency
        const swiperCSSLink = document.createElement('link');
        swiperCSSLink.rel = 'preload';
        swiperCSSLink.href = @json(asset('assets/css/swiper-bundle.min.css'));
        swiperCSSLink.as = 'style';
        swiperCSSLink.onload = function() { this.onload = null; this.rel = 'stylesheet'; };
        document.head.appendChild(swiperCSSLink);
        
        return ensureScript('swiper-js', @json(asset('assets/js/swiper-bundle.min.js')));
    };

    const initShowcaseSwiper = () => {
        const showcaseEl = document.querySelector('.showcase-swiper');
        if (!showcaseEl) return;
        
        // Prevent double initialization
        if (showcaseEl.classList.contains('swiper-initialized') || showcaseEl.swiper) {
            return;
        }
        
        // Ensure navigation buttons exist - use wrapper scope
        const wrapper = showcaseEl.closest('.showcase-swiper-wrapper') || showcaseEl.parentElement;
        const prevButton = wrapper.querySelector('.swiper-button-prev.swiper-nav-button');
        const nextButton = wrapper.querySelector('.swiper-button-next.swiper-nav-button');
        
        const isMobile = window.innerWidth < 992;
        
        // Ensure buttons exist and are visible
        if (prevButton && nextButton) {
            prevButton.style.display = 'flex';
            nextButton.style.display = 'flex';
            prevButton.style.visibility = 'visible';
            nextButton.style.visibility = 'visible';
            prevButton.style.opacity = '1';
            nextButton.style.opacity = '1';
        }

        try {
            // Different autoplay delay for mobile (3 seconds) vs desktop (5 seconds)
            const autoplayDelay = isMobile ? 3000 : 5000;
            
            const showcaseSwiper = new Swiper('.showcase-swiper', {
            slidesPerView: 1,
            spaceBetween: 0,
            loop: true,
                autoplay: { 
                    delay: autoplayDelay, 
                    disableOnInteraction: false,
                    pauseOnMouseEnter: false,
                    enabled: true
                },
                navigation: { 
                    nextEl: nextButton, 
                    prevEl: prevButton,
                    disabledClass: 'swiper-button-disabled',
                },
                preloadImages: true,
                updateOnWindowResize: true,
                watchOverflow: true,
                touchEventsTarget: 'container',
                allowTouchMove: true,
                grabCursor: true,
                simulateTouch: true,
                touchRatio: 1,
                touchAngle: 45, // Allow diagonal swipes
                threshold: 5, // Minimum distance for swipe
                on: {
                    init: function() {
                        // بدء Autoplay دائماً
                        if (this.autoplay) {
                            setTimeout(() => {
                                this.autoplay.start();
                            }, 100);
                        }
                        // إظهار الأزرار على الديسكتوب فقط، إخفاؤها على الموبايل
                        if (prevButton && nextButton) {
                            if (!isMobile) {
                                // Desktop: show buttons
                                prevButton.style.pointerEvents = 'auto';
                                nextButton.style.pointerEvents = 'auto';
                                prevButton.style.zIndex = '1000';
                                nextButton.style.zIndex = '1000';
                                prevButton.style.display = 'flex';
                                nextButton.style.display = 'flex';
                                prevButton.style.visibility = 'visible';
                                nextButton.style.visibility = 'visible';
                                prevButton.style.opacity = '1';
                                nextButton.style.opacity = '1';
                                prevButton.style.touchAction = 'manipulation';
                                nextButton.style.touchAction = 'manipulation';
                                prevButton.style.webkitTapHighlightColor = 'transparent';
                                nextButton.style.webkitTapHighlightColor = 'transparent';
                            } else {
                                // Mobile: hide buttons
                                prevButton.style.display = 'none';
                                nextButton.style.display = 'none';
                            }
                        }
                    },
                    touchEnd: function(swiper, event) {
                        // استئناف Autoplay بعد اللمس
                        if (this.autoplay) {
                            setTimeout(() => {
                                if (!this.autoplay.running) {
                                    this.autoplay.start();
                                }
                            }, 2000);
                        }
                    },
                slideChangeTransitionStart: function () {
                    this.slides.forEach(slide => {
                        slide.querySelectorAll('.animate__animated').forEach(el => {
                            el.classList.remove('animate__fadeInUp', 'animate__delay-1s', 'animate__delay-2s');
                        });
                    });
                },
                slideChangeTransitionEnd: function () {
                    const activeSlide = this.slides[this.activeIndex];
                    activeSlide.querySelector('.tagline')?.classList.add('animate__fadeInUp');
                    activeSlide.querySelector('h2')?.classList.add('animate__fadeInUp', 'animate__delay-1s');
                    activeSlide.querySelector('.btn-slide')?.classList.add('animate__fadeInUp', 'animate__delay-2s');
                },
            },
        });

            // إضافة Event Listeners للأزرار فقط على الديسكتوب (مخفية على الموبايل)
            if (prevButton && nextButton && !isMobile) {
                // Function to handle button click
                const handlePrev = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    if (showcaseSwiper && !showcaseSwiper.destroyed) {
                        showcaseSwiper.slidePrev();
                        if (showcaseSwiper.autoplay) {
                            showcaseSwiper.autoplay.stop();
                            setTimeout(() => {
                                showcaseSwiper.autoplay.start();
                            }, 3000);
                        }
                    }
                    return false;
                };
                
                const handleNext = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    if (showcaseSwiper && !showcaseSwiper.destroyed) {
                        showcaseSwiper.slideNext();
                        if (showcaseSwiper.autoplay) {
                            showcaseSwiper.autoplay.stop();
                            setTimeout(() => {
                                showcaseSwiper.autoplay.start();
                            }, 3000);
                        }
                    }
                    return false;
                };
                
                // Clone buttons to remove any existing listeners
                const newPrevButton = prevButton.cloneNode(true);
                const newNextButton = nextButton.cloneNode(true);
                prevButton.parentNode.replaceChild(newPrevButton, prevButton);
                nextButton.parentNode.replaceChild(newNextButton, nextButton);
                
                // Apply styles to new buttons
                newPrevButton.style.display = 'flex';
                newNextButton.style.display = 'flex';
                newPrevButton.style.visibility = 'visible';
                newNextButton.style.visibility = 'visible';
                newPrevButton.style.opacity = '1';
                newNextButton.style.opacity = '1';
                newPrevButton.style.pointerEvents = 'auto';
                newNextButton.style.pointerEvents = 'auto';
                newPrevButton.style.zIndex = '1000';
                newNextButton.style.zIndex = '1000';
                newPrevButton.style.touchAction = 'manipulation';
                newNextButton.style.touchAction = 'manipulation';
                
                // Add multiple event types for maximum compatibility
                ['click', 'touchend'].forEach(eventType => {
                    newPrevButton.addEventListener(eventType, handlePrev, { 
                        passive: false, 
                        capture: true 
                    });
                    newNextButton.addEventListener(eventType, handleNext, { 
                        passive: false, 
                        capture: true 
                    });
                });
                
                // Also use Swiper's navigation if available
                if (showcaseSwiper.navigation) {
                    showcaseSwiper.navigation.prevEl = newPrevButton;
                    showcaseSwiper.navigation.nextEl = newNextButton;
                    showcaseSwiper.navigation.update();
                }
            } else if (isMobile && prevButton && nextButton) {
                // Hide buttons on mobile
                prevButton.style.display = 'none';
                nextButton.style.display = 'none';
            }

        } catch (e) {
            console.error('Failed to initialize showcase swiper:', e);
        }

        // التأكد من بدء Autoplay
        setTimeout(() => {
            const swiperInstance = showcaseEl.swiper;
            if (swiperInstance && swiperInstance.autoplay) {
                swiperInstance.autoplay.start();
            }
        }, 200);
    };

    const initBrandSwiper = () => {
        const brandSwiperEl = document.querySelector('.brand-swiper');
        if (!brandSwiperEl) return;
        
        // Prevent double initialization
        if (brandSwiperEl.classList.contains('swiper-initialized') || brandSwiperEl.swiper) {
            return;
        }

        const wrapper = brandSwiperEl.querySelector('.swiper-wrapper');
        const existingClones = wrapper.querySelectorAll('.swiper-slide-clone');
        existingClones.forEach(clone => clone.remove());

        const originalSlides = Array.from(wrapper.children);
        const originalCount = originalSlides.length;

        if (originalCount > 0 && originalCount < 5) {
            const clonesNeeded = originalCount === 1 ? 5 : originalCount === 2 ? 3 : 2;
            const fragment = document.createDocumentFragment();

            for (let i = 0; i < clonesNeeded; i++) {
                const clone = originalSlides[i % originalCount].cloneNode(true);
                clone.classList.add('swiper-slide-clone');
                fragment.appendChild(clone);
            }

            wrapper.appendChild(fragment);
        }

        const totalSlides = wrapper.children.length;
        const isMobile = window.innerWidth < 992;

        const brandSwiper = new Swiper('.brand-swiper', {
            loop: totalSlides > 1,
            loopAdditionalSlides: Math.max(0, totalSlides - originalCount),
            slidesPerView: 'auto',
            spaceBetween: isMobile ? 30 : 80, // مسافة أصغر على الموبايل لكن نفس السلوك
            centeredSlides: totalSlides > 1,
            speed: 3000,
            allowTouchMove: true, // Enable touch on mobile
            grabCursor: true,
            touchEventsTarget: 'container', // Ensure touch events work on container
            autoplay: totalSlides > 1 ? { 
                delay: isMobile ? 3000 : 2000, // 3 seconds on mobile, 2 seconds on desktop
                disableOnInteraction: false,
                pauseOnMouseEnter: false,
                enabled: true
            } : false,
            simulateTouch: true,
            touchRatio: 1,
            touchAngle: 45, // Allow diagonal swipes
            threshold: 5, // Minimum distance for swipe
            on: {
                init: function() {
                    // بدء Autoplay دائماً
                    if (totalSlides > 1 && this.autoplay) {
                        setTimeout(() => {
                            this.autoplay.start();
                        }, 100);
                    }
                },
                autoplayStart: function() {
                    // Autoplay started successfully
                },
                touchEnd: function() {
                    // استئناف Autoplay بعد اللمس
                    if (this.autoplay) {
                        setTimeout(() => {
                            if (!this.autoplay.running) {
                                this.autoplay.start();
                            }
                        }, 2000);
                    }
                }
            }
        });

        // التأكد من بدء Autoplay بعد التهيئة
        if (totalSlides > 1) {
            setTimeout(() => {
                if (brandSwiper && brandSwiper.autoplay) {
                    brandSwiper.autoplay.start();
                }
            }, 300);
            
            // Double check autoplay is running
            setTimeout(() => {
                if (brandSwiper && brandSwiper.autoplay && !brandSwiper.autoplay.running) {
                    brandSwiper.autoplay.start();
                }
            }, 500);
        }
    };

    let marketsSwiper;
    let productsSwiper;
    const mobileSwiperOptions = {
        slidesPerView: 'auto',
        spaceBetween: 15,
        freeMode: true,
        scrollbar: {
            el: '.swiper-scrollbar',
            hide: false,
            draggable: true,
        },
        grabCursor: true,
        watchOverflow: true,
        resistance: true,
        resistanceRatio: 0.85,
    };

    const initMobileSwipers = () => {
        const isMobileView = window.innerWidth < 992;
        
        if (isMobileView) {
            // Initialize markets swiper
            const marketsEl = document.querySelector('.markets-swiper');
            if (marketsEl && !marketsSwiper) {
                try {
                    const scrollbarEl = marketsEl.querySelector('.swiper-scrollbar');
                    marketsSwiper = new Swiper('.markets-swiper', {
                        ...mobileSwiperOptions,
                        scrollbar: scrollbarEl ? {
                            el: scrollbarEl,
                            hide: false,
                            draggable: true,
                        } : false,
                    });
                } catch (e) {
                    console.warn('Failed to init markets swiper:', e);
                }
            }
            
            // Initialize products swiper
            const productsEl = document.querySelector('.products-swiper');
            if (productsEl && !productsSwiper) {
                try {
                    const scrollbarEl = productsEl.querySelector('.swiper-scrollbar');
                    productsSwiper = new Swiper('.products-swiper', {
                        ...mobileSwiperOptions,
                        scrollbar: scrollbarEl ? {
                            el: scrollbarEl,
                            hide: false,
                            draggable: true,
                        } : false,
                    });
                } catch (e) {
                    console.warn('Failed to init products swiper:', e);
                }
            }
        } else {
            // Destroy on desktop
            if (marketsSwiper) {
                try {
                marketsSwiper.destroy(true, true);
                } catch (e) {
                    console.warn('Error destroying markets swiper:', e);
                }
                marketsSwiper = undefined;
            }
            if (productsSwiper) {
                try {
                productsSwiper.destroy(true, true);
                } catch (e) {
                    console.warn('Error destroying products swiper:', e);
                }
                productsSwiper = undefined;
            }
        }
    };

    let swipersInitialized = false;
    const setupSwipers = () => {
        if (swipersInitialized || typeof Swiper === 'undefined') return;
        swipersInitialized = true;
        initShowcaseSwiper();
        initBrandSwiper();
        initMobileSwipers();
        
        // Handle resize with debounce
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                initMobileSwipers();
            }, 250);
        });
    };

    const triggerSwiperSetup = () => {
        if (swipersInitialized) return;
        ensureSwiperAssets()
            .then(() => {
                setupSwipers();
            })
            .catch(err => {
                console.warn('Swiper failed to load:', err);
                // Fallback: ensure sections are visible even without Swiper
                document.querySelectorAll('.markets-swiper, .products-swiper').forEach(el => {
                    el.style.display = 'block';
                    el.style.overflowX = 'auto';
                    el.style.webkitOverflowScrolling = 'touch';
                });
            });
    };

    // Priority initialization for mobile swipers - load immediately on mobile
    const mobileSwiperTargets = document.querySelectorAll('.markets-swiper, .products-swiper');
    if (mobileSwiperTargets.length && isMobile) {
        // Load Swiper immediately on mobile for better UX
        ensureSwiperAssets()
            .then(() => {
                if (typeof Swiper !== 'undefined') {
                    initMobileSwipers();
                    swipersInitialized = true;
                }
            })
            .catch(err => {
                console.warn('Mobile Swiper failed to load:', err);
                // Fallback CSS scrolling
                mobileSwiperTargets.forEach(el => {
                    el.style.display = 'block';
                    el.style.overflowX = 'auto';
                    el.style.webkitOverflowScrolling = 'touch';
                });
            });
    }

    // Brand swiper should load immediately on mobile (like shop page)
    const brandSwiperEl = document.querySelector('.brand-swiper');
    if (brandSwiperEl) {
        if (isMobile) {
            // Load immediately on mobile for better UX
            ensureSwiperAssets()
                .then(() => {
                    if (typeof Swiper !== 'undefined') {
                        initBrandSwiper();
                        swipersInitialized = true;
                    }
                })
                .catch(err => console.warn('Brand Swiper failed to load:', err));
        } else {
            // Lazy load on desktop
            const swiperObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        requestIdleCallback(() => {
                            triggerSwiperSetup();
                        }, { timeout: 1000 });
                        obs.disconnect();
                    }
                });
            }, { rootMargin: '0px 0px 200px 0px' });
            swiperObserver.observe(brandSwiperEl);

            requestIdleCallback(() => {
                triggerSwiperSetup();
            }, { timeout: 1500 });
        }
    }

    // Other swipers (showcase) can load lazily
    const showcaseSwiperEl = document.querySelector('.showcase-swiper');
    if (showcaseSwiperEl) {
        const swiperObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    requestIdleCallback(() => {
                        triggerSwiperSetup();
                    }, { timeout: 1000 });
                    obs.disconnect();
                }
            });
        }, { rootMargin: '0px 0px 200px 0px' });
        swiperObserver.observe(showcaseSwiperEl);

        requestIdleCallback(() => {
            triggerSwiperSetup();
        }, { timeout: isMobile ? 2000 : 1500 });
    }

    const initAOS = () => {
        const aosOptions = {
            duration: isMobile ? 400 : 800,
            once: true,
            offset: isMobile ? 50 : 120,
            delay: isMobile ? 0 : 100,
            easing: 'ease-out',
            useClassNames: false, // Reduce forced reflows
            disableMutationObserver: false,
            debounceDelay: 50, // Debounce to reduce reflows
            throttleDelay: 99 // Throttle to reduce reflows
        };
        
        // Defer AOS loading to reduce main-thread work
        requestIdleCallback(() => {
        ensureScript('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js')
            .then(() => {
                if (window.AOS) {
                        // Use requestAnimationFrame to batch DOM reads/writes
                        requestAnimationFrame(() => {
                    window.AOS.init(aosOptions);
                        });
                }
            })
            .catch(err => console.warn('AOS failed to load:', err));
        }, { timeout: 2000 });
    };

    // Polyfill for requestIdleCallback
    if (!window.requestIdleCallback) {
        window.requestIdleCallback = function(cb, options) {
            const timeout = options?.timeout || 0;
            const start = Date.now();
            return setTimeout(function() {
                cb({
                    didTimeout: false,
                    timeRemaining: function() {
                        return Math.max(0, 50 - (Date.now() - start));
                    }
                });
            }, 1);
        };
        window.cancelIdleCallback = function(id) {
            clearTimeout(id);
    };
    }

    const aosElements = document.querySelectorAll('[data-aos]');
    if (aosElements.length) {
        // Defer AOS initialization to reduce initial load impact
        requestIdleCallback(initAOS, { timeout: isMobile ? 2000 : 1500 });
    }

    const initParticles = () => {
        const target = document.getElementById('particles-js');
        if (!target || isMobile) return;

        ensureScript('particles-js', 'https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js')
            .then(() => {
                if (window.particlesJS) {
                    window.particlesJS('particles-js', {
                        particles: {
                            number: { value: 45, density: { enable: true, value_area: 800 } },
                            color: { value: '#ffffff' },
                            shape: { type: 'circle' },
                            opacity: {
                                value: 0.45,
                                random: true,
                                anim: { enable: true, speed: 1, opacity_min: 0.1, sync: false }
                            },
                            size: { value: 2, random: true },
                            line_linked: { enable: false },
                            move: {
                                enable: true,
                                speed: 0.9,
                                direction: 'top',
                                random: true,
                                out_mode: 'out'
                            }
                        },
                        interactivity: {
                            detect_on: 'canvas',
                            events: { onhover: { enable: false }, onclick: { enable: false } }
                        },
                        retina_detect: true
                    });
                }
            })
            .catch(err => console.warn('Particles.js failed to load:', err));
    };

    const particlesTarget = document.getElementById('particles-js');
    if (particlesTarget && !isMobile) {
        const heroObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    initParticles();
                    obs.disconnect();
                }
            });
        }, { rootMargin: '0px 0px -30% 0px' });
        heroObserver.observe(particlesTarget);
        setTimeout(initParticles, 2500);
    }

    // Back to top button behaviour
    const backToTopButton = document.getElementById('back-to-top');
    if (backToTopButton) {
        window.addEventListener('scroll', () => {
            backToTopButton.classList.toggle('visible', window.scrollY > 300);
        });
    }

    // Stats counter animation
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        const statsObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.querySelectorAll('.stat-number').forEach(item => {
                        const target = Number(item.getAttribute('data-target'));
                        if (item.dataset.animated === 'true') return;

                        item.dataset.animated = 'true';
                        const duration = 2000;
                        const start = 0;
                        let startTime = null;

                        const step = (currentTime) => {
                            if (!startTime) startTime = currentTime;
                            const progress = Math.min((currentTime - startTime) / duration, 1);
                            item.innerHTML = Math.floor(progress * (target - start) + start).toLocaleString();
                            if (progress < 1) {
                                window.requestAnimationFrame(step);
                            }
                        };
                        window.requestAnimationFrame(step);
                    });
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        statsObserver.observe(statsSection);
    }

    // Smooth scroll for hero CTA button and scroll indicator
    const heroCtaButton = document.getElementById('hero-cta-button');
    const scrollDownLink = document.getElementById('scroll-down-link');

    function smoothScrollTo(targetId) {
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            const headerOffset = 80; // Account for fixed header if exists
            const elementPosition = targetElement.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    }

    if (heroCtaButton) {
        heroCtaButton.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId && targetId.startsWith('#')) {
                smoothScrollTo(targetId);
            }
        });
    }

    if (scrollDownLink) {
        scrollDownLink.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId && targetId.startsWith('#')) {
                smoothScrollTo(targetId);
            }
        });
    }

    // Ensure smooth scroll behavior is enabled globally
    if (!document.documentElement.style.scrollBehavior) {
        document.documentElement.style.scrollBehavior = 'smooth';
    }
});
</script>
@endpush