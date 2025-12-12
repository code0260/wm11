@extends('layouts.app')

@section('title', __('main.about_meta_title'))
 
@push('styles')
    {{-- ✅ Added AOS library for animations --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/about.css') }}">
@endpush

@section('content')
<main>

    <section class="about-hero-section" style="background-image: url('{{ asset('assets/images/about/hero-bg.jpg') }}');">
        <div class="container" data-aos="fade-up">
            <h1>{{ __('main.about_hero_title') }}</h1>
            <p>{{ __('main.about_hero_subtitle') }}</p>
        </div>
    </section>

    <section class="our-story-section section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="{{ asset('assets/images/about/story-image.jpg') }}" alt="{{ __('main.about_story_alt') }}" class="img-fluid story-image">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="story-content">
                        <h2>{{ __('main.about_story_title') }}</h2>
                        <p>{{ __('main.about_story_p1') }}</p>
                        <p>{{ __('main.about_story_p2') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mission-vision-section section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="mission-vision-card">
                        <div class="icon"><i class="fas fa-bullseye"></i></div>
                        <h3>{{ __('main.about_mission_title') }}</h3>
                        <p>{{ __('main.about_mission_desc') }}</p>
                    </div>
                </div>
                 <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="mission-vision-card">
                         <div class="icon"><i class="fas fa-eye"></i></div>
                        <h3>{{ __('main.about_vision_title') }}</h3>
                        <p>{{ __('main.about_vision_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Company Information Section --}}
    <section class="company-info-section section-padding" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title">{{ __('main.about_company_name') }}</h2>
                    <p class="section-subtitle">{{ __('main.about_company_founded') }} | {{ __('main.about_company_specialization') }}</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="company-info-card" data-aos="fade-up">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <strong>{{ __('main.contact_info_address_label') }}</strong>
                                        <p>{!! $locationSetting && $locationSetting->address_en ? (app()->getLocale() == 'ar' ? $locationSetting->address_ar : $locationSetting->address_en) : __('main.about_company_address') !!}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <i class="fas fa-building"></i>
                                    <div>
                                        <strong>{{ __('main.about_company_cr') }}</strong>
                                        <p>{{ __('main.about_company_cr_value') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <i class="fas fa-file-invoice"></i>
                                    <div>
                                        <strong>{{ __('main.about_company_vat') }}</strong>
                                        <p>{{ __('main.about_company_vat_value') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <strong>{{ __('main.about_company_postal') }}</strong>
                                        <p>{{ __('main.about_company_postal_value') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CEO Message Section --}}
    <section class="ceo-message-section section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="ceo-message-card" data-aos="fade-up">
                        <div class="ceo-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <h3 class="ceo-title">{{ __('main.about_ceo_title') }}</h3>
                        <p class="ceo-message">{{ __('main.about_ceo_message') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Clients & Partners Section --}}
    <section class="clients-partners-section section-padding" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12" data-aos="fade-up">
                    <h2 class="section-title">{{ __('main.about_clients_title') }}</h2>
                    <p class="section-subtitle">{{ __('main.about_clients_subtitle') }}</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="client-category-card">
                        <div class="category-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <h4>{{ __('main.about_clients_government') }}</h4>
                        <p>{{ __('main.about_clients_government_list') }}</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="client-category-card">
                        <div class="category-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4>{{ __('main.about_clients_commercial') }}</h4>
                        <p>{{ __('main.about_clients_commercial_list') }}</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="client-category-card">
                        <div class="category-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h4>{{ __('main.about_clients_retail') }}</h4>
                        <p>{{ __('main.about_clients_retail_list') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- International Partnerships Section --}}
    <section class="partners-section section-padding">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12" data-aos="fade-up">
                    <h2 class="section-title">{{ __('main.about_partners_title') }}</h2>
                    <p class="section-subtitle">{{ __('main.about_partners_subtitle') }}</p>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="partner-card">
                        <div class="partner-icon">
                            <i class="fas fa-industry"></i>
                        </div>
                        <h4 class="partner-name">{{ __('main.about_partners_fuji') }}</h4>
                        <div class="partner-badge">
                            <i class="fas fa-globe"></i>
                            <span>Global</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="partner-card">
                        <div class="partner-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4 class="partner-name">{{ __('main.about_partners_sanyo') }}</h4>
                        <div class="partner-badge">
                            <i class="fas fa-globe"></i>
                            <span>Global</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="partner-card">
                        <div class="partner-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <h4 class="partner-name">{{ __('main.about_partners_montanari') }}</h4>
                        <div class="partner-badge">
                            <i class="fas fa-flag"></i>
                            <span>{{ __('main.about_partners_montanari_country') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="250">
                    <div class="partner-card">
                        <div class="partner-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h4 class="partner-name">{{ __('main.about_partners_sicor') }}</h4>
                        <div class="partner-badge">
                            <i class="fas fa-flag"></i>
                            <span>{{ __('main.about_partners_sicor_country') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="partner-card">
                        <div class="partner-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h4 class="partner-name">{{ __('main.about_partners_sassi') }}</h4>
                        <div class="partner-badge">
                            <i class="fas fa-flag"></i>
                            <span>{{ __('main.about_partners_sassi_country') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="350">
                    <div class="partner-card">
                        <div class="partner-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <h4 class="partner-name">{{ __('main.about_partners_mona') }}</h4>
                        <div class="partner-badge">
                            <i class="fas fa-flag"></i>
                            <span>{{ __('main.about_partners_mona_country') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="partner-card">
                        <div class="partner-icon">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <h4 class="partner-name">{{ __('main.about_partners_tnofab') }}</h4>
                        <div class="partner-badge">
                            <i class="fas fa-flag"></i>
                            <span>{{ __('main.about_partners_tnofab_country') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="global-reach-section section-padding">
        <div class="container">
             <div class="row text-center">
                <div class="col-12">
                    <h2 class="section-title" data-aos="fade-up">{{ __('main.about_legacy_title') }}</h2>
                    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">{{ __('main.about_legacy_subtitle') }}</p>
                </div>
            </div>
            <div class="row">
                @if($statsItems && $statsItems->count() > 0)
                    @foreach($statsItems as $index => $stat)
                    <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 100) }}">
                        <div class="stat-item">
                            <span class="stat-number" data-target="{{ $stat->value }}">0</span>{{ $stat->suffix }}
                            <h4 class="stat-title">{{ app()->getLocale() == 'ar' ? $stat->title_ar : $stat->title_en }}</h4>
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Fallback to default static content --}}
                <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <span class="stat-number" data-target="1500">0</span>+
                        <h4 class="stat-title">{{ __('main.about_legacy_stat1') }}</h4>
                    </div>
                </div>
                 <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <span class="stat-number" data-target="10">0</span>+
                        <h4 class="stat-title">{{ __('main.about_legacy_stat2') }}</h4>
                    </div>
                </div>
                 <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <span class="stat-number" data-target="99">0</span>%
                        <h4 class="stat-title">{{ __('main.about_legacy_stat3') }}</h4>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <section class="cta-section-v2">
        @php
            $ctaImage = $ctaSetting && $ctaSetting->background_image
                ? asset('storage/' . $ctaSetting->background_image)
                : asset('assets/images/cta-business.jpg');
            $ctaTitle = $ctaSetting && $ctaSetting->title_en
                ? (app()->getLocale() == 'ar' ? $ctaSetting->title_ar : $ctaSetting->title_en)
                : __('main.home_cta_title');
            $ctaSubtitle = $ctaSetting && $ctaSetting->subtitle_en
                ? (app()->getLocale() == 'ar' ? $ctaSetting->subtitle_ar : $ctaSetting->subtitle_en)
                : __('main.home_cta_subtitle');
            $ctaButtonText = $ctaSetting && $ctaSetting->button_text_en
                ? (app()->getLocale() == 'ar' ? $ctaSetting->button_text_ar : $ctaSetting->button_text_en)
                : __('main.home_cta_button');
            $ctaButtonLink = $ctaSetting && $ctaSetting->button_link
                ? $ctaSetting->button_link
                : route('home.contact', ['locale' => app()->getLocale()]);
        @endphp
        <img src="{{ $ctaImage }}" class="cta-bg" alt="{{ $ctaTitle }}">
        <div class="cta-overlay"></div>
        <div class="container cta-content" data-aos="zoom-in">
            <h2 class="section-title">{{ $ctaTitle }}</h2>
            <p class="section-subtitle">{{ $ctaSubtitle }}</p>
            <a href="{{ $ctaButtonLink }}" class="btn btn-cta">{{ $ctaButtonText }}</a>
        </div>
    </section>

</main>
@endsection

@push('scripts')
{{-- Scripts remain the same, no changes needed here --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });
    function animate(obj, initVal, lastVal, duration) {
        let startTime = null;
        const step = (currentTime) => {
            if (!startTime) {
                startTime = currentTime;
            }
            const progress = Math.min((currentTime - startTime) / duration, 1);
            obj.innerHTML = Math.floor(progress * (lastVal - initVal) + initVal).toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const statItems = entry.target.querySelectorAll('.stat-number');
                statItems.forEach(item => {
                    const target = +item.getAttribute('data-target');
                    animate(item, 0, target, 2000);
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    const reachSection = document.querySelector('.global-reach-section');
    if(reachSection) {
        observer.observe(reachSection);
    }
});
</script>
@endpush