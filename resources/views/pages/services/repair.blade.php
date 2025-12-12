@extends('layouts.app')

@section('title', __('main.service_repair_meta_title'))

@push('styles')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- The existing style block remains the same --}}
<style>
   .service-details-page .page-title {
    background-image: linear-gradient(to top, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.2) 50%, transparent 100%), url("{{ asset('assets/images/services/service-page-header-bg.webp') }}");
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    background-color: #000000;
    min-height: 450px; padding: 40px 20px; color: #fff; display: flex; align-items: center; justify-content: center; text-align: center;
    }
    .hero-content-container { max-width: 850px; }
    .hero-title { font-family: 'Jost', sans-serif; font-size: 3.5rem; font-weight: 700; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6); margin-bottom: 1rem; line-height: 1.2; color: #fff; }
    .hero-subtitle { font-family: 'Jost', sans-serif; font-size: 1.25rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 2.5rem; line-height: 1.6; font-weight: 400; }
    .hero-buttons .btn { font-family: 'Jost', sans-serif; padding: 12px 35px; border-radius: 50px; font-weight: 600; text-transform: uppercase; margin: 0.5rem; border: 2px solid transparent; transition: all 0.3s ease; letter-spacing: 0.5px; line-height: 1.5; }
    .btn-hero-primary { background-color: var(--wm-red, #A52A2A); border-color: var(--wm-red, #A52A2A); color: #fff; }
    .btn-hero-primary:hover { background-color: var(--wm-red-dark, #7A1F1F); border-color: var(--wm-red-dark, #7A1F1F); transform: scale(1.05); }
    .btn-hero-secondary { background-color: rgba(255, 255, 255, 0.1); border-color: #fff; color: #fff; }
    .service-details.section { margin-top: 60px; }
    .btn-hero-secondary:hover { background-color: #fff; color: var(--wm-dark-gray, #333); transform: scale(1.05); }
    .service-details .service-box { padding: 25px; box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.08); margin-bottom: 30px; background-color: #fff; border-radius: 8px; }
    .service-details .service-box h4 { font-size: 1.25rem; font-weight: 700; color: #333; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #A52A2A; display: inline-block; }
    .service-details .services-list a, .service-details .download-catalog a { color: #333; background-image: linear-gradient(#A52A2A, #A52A2A); background-position: 0% 100%; background-repeat: no-repeat; background-size: 0% 2px; transition: background-size .3s, color .3s; padding: 10px 5px; display: flex; align-items: center; border-bottom: 1px solid #F8F8F8; text-decoration: none; font-weight: 500; }
    .service-details .services-list a:last-child, .service-details .download-catalog a:last-child { border-bottom: none; }
    .service-details .services-list a:hover, .service-details .download-catalog a:hover, .service-details .services-list a.active { background-size: 100% 2px; color: #A52A2A; }
    .service-details .services-list a i.bi, .service-details .download-catalog a i.bi { font-size: 1.1rem; margin-right: 10px; color: #A52A2A; width: 20px; text-align: center; }
    .service-details .help-box { background-color: #A52A2A; color: #fff; padding: 30px; text-align: center; border-radius: 8px; }
    .service-details .help-box .help-icon { font-size: 2.8rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 15px; }
    .service-details .help-box h4 { font-size: 1.3rem; font-weight: 700; margin-bottom: 10px; color: #fff; }
    .service-details .help-box p { font-size: 0.9rem; margin-bottom: 8px; line-height: 1.5; }
    .service-details .help-box p a { color: #fff; text-decoration: underline; }
    .service-main-content img.services-img { width: 100%; height: auto; border-radius: 8px; box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1); }
    .service-main-content h3 { font-size: 2rem; font-weight: 700; color: #333; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #A52A2A; display: inline-block; }
    .service-main-content h4.sub-heading { font-size: 1.4rem; font-weight: 600; color: #333; margin-top: 2.5rem; margin-bottom: 1rem; }
    .service-main-content p { line-height: 1.8; margin-bottom: 1.2rem; color: #444; font-size: 1rem; }
    .service-main-content ul { list-style: none; padding-left: 0; margin-bottom: 1.5rem; }
    .service-main-content ul li { padding-left: 30px; position: relative; margin-bottom: 10px; font-size: 1rem; line-height: 1.7; }
    .service-main-content ul li i.bi-check-circle-fill { position: absolute; left: 0; top: 4px; font-size: 1.1rem; color: #A52A2A; }
    .service-main-content .btn-contact-service { background-color: #A52A2A; border-color: #A52A2A; color: #fff; padding: 12px 30px; font-weight: bold; border-radius: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
    .service-main-content .btn-contact-service:hover { background-color: #7A1F1F; border-color: #7A1F1F; }
@media (max-width: 991px) { .service-details .col-lg-4 { margin-bottom: 2.5rem; } }
@media (max-width: 767px) {
    .service-details-page .page-title { min-height: 350px; padding: 30px 15px; }
    .hero-title { font-size: 2.5rem; }
    .hero-subtitle { font-size: 1.1rem; margin-bottom: 1.5rem; }
    .hero-buttons .btn { padding: 10px 25px; font-size: 0.9rem; }
    .service-details.section { margin-top: 40px; }
    .service-main-content h3 { font-size: 1.6rem; }
    .service-main-content h4.sub-heading { font-size: 1.2rem; }
    .service-main-content .col-md-5 { margin-bottom: 1.5rem; }
}
</style>
@endpush

@section('content')
<main class="main service-details-page">
   <div class="page-title dark-background" data-aos="fade">
    <div class="container hero-content-container">
        <h1 class="hero-title" data-aos="fade-up">{{ __('main.service_repair_hero_title') }}</h1>
        <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="100">
            {{ __('main.service_repair_hero_subtitle') }}
        </p>
        <div class="hero-buttons" data-aos="fade-up" data-aos-delay="200">
            <a href="{{ route('home.contact') }}?subject=EmergencyRepair" class="btn btn-hero-primary">{{ __('main.service_repair_hero_button1') }}</a>
            <a href="https://wa.me/966599983855" target="_blank" class="btn btn-hero-secondary">{{ __('main.service_repair_hero_button2') }}</a>
        </div>
    </div>
</div>

    <section class="service-details section">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-box">
                        <h4>{{ __('main.service_sidebar_title') }}</h4>
                        <div class="services-list">
                            <a href="{{ route('services.page', ['slug' => 'repair']) }}" class="active"><i class="bi bi-tools"></i>{{ __('main.service_sidebar_link_repair') }}</a>
                            <a href="{{ route('services.page', ['slug' => 'preventive-maintenance']) }}"><i class="bi bi-shield-check"></i>{{ __('main.service_sidebar_link_maintenance') }}</a>
                            <a href="{{ route('services.page', ['slug' => 'modernization']) }}"><i class="bi bi-arrow-up-circle"></i>{{ __('main.service_sidebar_link_modernization') }}</a>
                            <a href="{{ route('services.page', ['slug' => 'new-installations']) }}"><i class="bi bi-building"></i>{{ __('main.service_sidebar_link_installations') }}</a>
                            <a href="{{ route('services.page', ['slug' => 'strategic-accounts']) }}"><i class="bi bi-person-check"></i>{{ __('main.service_sidebar_link_strategic') }}</a>
                        </div>
                    </div>

                    <div class="help-box d-flex flex-column align-items-center">
                        <i class="bi bi-headset help-icon"></i>
                        <h4>{{ __('main.service_helpbox_title') }}</h4>
                        <p>{{ __('main.service_helpbox_subtitle_repair') }}</p>
<p class="d-flex align-items-center">
    <i class="bi bi-whatsapp {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }}"></i>
    <a href="https://wa.me/966599983855" target="_blank" style="color: #fff;" dir="ltr">+966 59 998 3855</a>
</p>                        <p class="d-flex align-items-center"><i class="bi bi-envelope-fill {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }}"></i><a href="mailto:SUPPORT@WMELEVATORS.COM" dir="ltr">SUPPORT@WMELEVATORS.COM</a></p>
                    </div>
                </div>

                <div class="col-lg-8 ps-lg-5 service-main-content" data-aos="fade-up" data-aos-delay="200">

                    <h3>{{ __('main.service_repair_content_title') }}</h3>

                    <div class="row align-items-center mt-4 mb-4 gy-4">
                        <div class="col-md-5">
                            <img src="{{ asset('assets/images/services/hero-maintenance.webp') }}" alt="{{ __('main.service_repair_img_alt') }}" class="img-fluid services-img">
                        </div>
                        <div class="col-md-7">
                            <p>{{ __('main.service_repair_p1') }}</p>
                            <p>{{ __('main.service_repair_p2') }}</p>
                        </div>
                    </div>

                    <h4 class="sub-heading">{{ __('main.service_repair_capabilities_title') }}</h4>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> {{ __('main.service_repair_f1') }}</li>
                        <li><i class="bi bi-check-circle-fill"></i> {{ __('main.service_repair_f2') }}</li>
                        <li><i class="bi bi-check-circle-fill"></i> {{ __('main.service_repair_f3') }}</li>
                        <li><i class="bi bi-check-circle-fill"></i> {{ __('main.service_repair_f4') }}</li>
                        <li><i class="bi bi-check-circle-fill"></i> {{ __('main.service_repair_f5') }}</li>
                        <li><i class="bi bi-check-circle-fill"></i> {{ __('main.service_repair_f6') }}</li>
                    </ul>

                    <h4 class="sub-heading">{{ __('main.service_repair_why_us_title') }}</h4>
                    <p>{{ __('main.service_repair_why_us_p1') }}</p>
                    <p>{{ __('main.service_repair_why_us_p2') }}</p>

                    <div class="mt-5 text-center">
                        <a href="{{ route('home.contact') }}?subject=RepairServiceInquiry" class="btn btn-lg btn-contact-service">{{ __('main.service_repair_cta_button') }}</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                offset: 50
            });
        });
    </script>
@endpush