@extends('layouts.app')

@section('title', __('main.contact_meta_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/contact.css') }}">
    <style>
    /* Professional Map Section */
    .google-map-section {
        position: relative;
        width: 100%;
        height: 550px;
        min-height: 550px;
        overflow: hidden;
        background-color: #1a1a1a;
        border-radius: 16px;
        margin: 60px auto;
        max-width: 1400px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .google-map-section iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
        position: absolute;
        top: 0;
        left: 0;
        filter: grayscale(20%) contrast(1.1);
        transition: filter 0.3s ease;
    }
    
    .google-map-section:hover iframe {
        filter: grayscale(0%) contrast(1);
    }
    
    /* Hide "View larger map" button */
    .google-map-section::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 180px;
        height: 50px;
        background: linear-gradient(to right, #1a1a1a 0%, transparent 100%);
        pointer-events: none;
        z-index: 1;
    }
    
    @media (max-width: 768px) {
        .google-map-section {
            height: 400px;
            min-height: 400px;
            margin: 40px 15px;
            border-radius: 12px;
        }
    }
    
    @media (max-width: 575px) {
        .google-map-section {
            height: 350px;
            min-height: 350px;
            margin: 30px 10px;
        }
    }
    
    </style>
@endpush

@section('content')
<main>
    <section class="contact-page-section contact-hero-section text-center">
        <div class="container">
            <h1 class="contact-page-title">{{ __('main.contact_hero_title') }}</h1>
            <p class="contact-page-subtitle">{{ __('main.contact_hero_subtitle') }}</p>
        </div>
    </section>

    <section class="contact-page-section">
        <div class="container">
            <div class="row g-5">
                {{-- Left Side: Contact Info --}}
                <div class="col-lg-5">
                    <div class="contact-info-box">
                        <h3>{{ __('main.contact_info_title') }}</h3>
                        
                        <div class="contact-info-item">
                            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h4>{{ __('main.contact_info_address_label') }}</h4>
                                <p>{!! $locationSetting && $locationSetting->address_en ? (app()->getLocale() == 'ar' ? $locationSetting->address_ar : $locationSetting->address_en) : __('main.footer_address') !!}</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="icon"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <h4>{{ __('main.contact_info_phone_label') }}</h4>
                                <p><a href="https://wa.me/{{ str_replace([' ', '+', '-'], '', $locationSetting->phone ?? '+966 59 998 3855') }}" target="_blank"><span dir="ltr">{{ $locationSetting->phone ?? '+966 59 998 3855' }}</span></a></p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h4>{{ __('main.contact_info_email_label') }}</h4>
                                <p><a href="mailto:{{ $locationSetting->email ?? 'INFO@WMELEVATORS.COM' }}"><span dir="ltr">{{ $locationSetting->email ?? 'INFO@WMELEVATORS.COM' }}</span></a></p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="icon"><i class="fas fa-clock"></i></div>
                            <div>
                                <h4>{{ __('main.contact_info_hours_label') }}</h4>
                                <p>{{ __('main.contact_info_hours_text') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Side: Contact Form --}}
                <div class="col-lg-7">
                    <div class="contact-form-box" id="contact-form">
                        <h3>{{ __('main.contact_form_title') }}</h3>
                        
                        @if(Session::has('success'))
                            <div class="alert alert-success" role="alert">
                                {{ Session::get('success') }}
                            </div>
                        @endif
 
                        <form name="contact-us-form" action="{{ route('home.contact.store', ['locale' => app()->getLocale()]) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="name" id="name" placeholder="{{ __('main.contact_form_name') }}" value="{{ old('name') }}" required>
                                        <label for="name">{{ __('main.contact_form_name') }} *</label>
                                        @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="phone" id="phone" placeholder="{{ __('main.contact_form_phone') }}" value="{{ old('phone') }}" required>
                                        <label for="phone">{{ __('main.contact_form_phone') }} *</label>
                                        @error('phone')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-12 mb-4">
                                     <div class="form-floating">
                                        <input type="email" class="form-control" name="email" id="email" placeholder="{{ __('main.contact_form_email') }}" value="{{ old('email') }}" required>
                                        <label for="email">{{ __('main.contact_form_email') }} *</label>
                                        @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                               <div class="col-12 mb-4">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="comment" id="comment" placeholder="{{ __('main.contact_form_message') }}" style="height: 150px" required>{{ old('comment', request('comment')) }}</textarea>
                                        <label for="comment">{{ __('main.contact_form_message') }}</label>
                                        @error('comment')<span class="text-danger">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-submit-contact">{{ __('main.contact_form_button') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
  
    <section class="contact-page-section pricing-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="contact-page-title" style="color: var(--wm-dark-gray);">{{ __('main.contact_tiers_title') }}</h2>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 d-flex align-items-stretch">
                    <div class="pricing-card">
                        <div class="icon"><i class="fas fa-building"></i></div>
                        <h3 class="tier-name">{{ __('main.contact_tier1_title') }}</h3>
                        <p class="tier-description">{{ __('main.contact_tier1_desc') }}</p>
                        <ul class="feature-list">
                            <li>{{ __('main.contact_tier1_f1') }}</li>
                            <li>{{ __('main.contact_tier1_f2') }}</li>
                            <li>{{ __('main.contact_tier1_f3') }}</li>
                            <li>{{ __('main.contact_tier1_f4') }}</li>
                        </ul>
                        <a href="#contact-form" class="btn btn-submit-contact btn-quote js-quote-button" data-service="{{ __('main.contact_tier1_title') }}">{{ __('main.footer_link_request_quote') }}</a>
                    </div>
                </div>

                <div class="col-lg-4 d-flex align-items-stretch">
                    <div class="pricing-card">
                        <div class="icon"><i class="fas fa-drafting-compass"></i></div>
                        <h3 class="tier-name">{{ __('main.contact_tier2_title') }}</h3>
                        <p class="tier-description">{{ __('main.contact_tier2_desc') }}</p>
                        <ul class="feature-list">
                            <li>{{ __('main.contact_tier2_f1') }}</li>
                            <li>{{ __('main.contact_tier2_f2') }}</li>
                            <li>{{ __('main.contact_tier2_f3') }}</li>
                            <li>{{ __('main.contact_tier2_f4') }}</li>
                        </ul>
                        <a href="#contact-form" class="btn btn-submit-contact btn-quote js-quote-button" data-service="{{ __('main.contact_tier2_title') }}">{{ __('main.footer_link_request_quote') }}</a>
                    </div>
                </div>

                <div class="col-lg-4 d-flex align-items-stretch">
                    <div class="pricing-card">
                        <div class="icon"><i class="fas fa-tools"></i></div>
                        <h3 class="tier-name">{{ __('main.contact_tier3_title') }}</h3>
                        <p class="tier-description">{{ __('main.contact_tier3_desc') }}</p>
                        <ul class="feature-list">
                            <li>{{ __('main.contact_tier3_f1') }}</li>
                            <li>{{ __('main.contact_tier3_f2') }}</li>
                            <li>{{ __('main.contact_tier3_f3') }}</li>
                            <li>{{ __('main.contact_tier3_f4') }}</li>
                        </ul>
                        <a href="#contact-form" class="btn btn-submit-contact btn-quote js-quote-button" data-service="{{ __('main.contact_tier3_title') }}">{{ __('main.footer_link_request_quote') }}</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="contact-page-section social-media-section text-center">
        <div class="container">
            <h2 class="contact-page-title">{{ __('main.contact_social_title') }}</h2>
            <p class="contact-page-subtitle">{{ __('main.contact_social_subtitle') }}</p>
       <div class="social-icons-list">
            <a href="https://www.facebook.com/profile.php?id=100067999953100&mibextid=ZbWKwL" class="social-icon-link facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://x.com/white_meteors?t=5Gkr_LMKkSCN09-nQneFtA&s=35" class="social-icon-link twitter" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>    <a href="https://www.instagram.com/white_meteors_elevators?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="social-icon-link instagram" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.linkedin.com/in/%D9%85%D8%A4%D8%B3%D8%B3%D8%A9-%D8%A7%D9%84%D8%B4%D9%87%D8%A8-%D9%84%D9%84%D9%85%D8%B5%D8%A7%D8%B9%D8%AF-%D9%85%D8%A4%D8%B3%D8%B3%D8%A9-%D8%A7%D9%84%D8%B4%D9%87%D8%A8-%D9%84%D9%84%D9%85%D8%B5%D8%A7%D8%B9%D8%AF-246208353?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" class="social-icon-link linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            <a href="https://youtube.com/@meteors-elevators-?si=WUoCqj-Q4u50STKA" class="social-icon-link youtube" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
        </div>
    </section>

    <section class="google-map-section">
        @php
            $mapLink = $locationSetting && $locationSetting->google_maps_link 
                ? $locationSetting->google_maps_link 
                : 'https://www.google.com/maps/search/?api=1&query=المملكة+العربية+السعودية+الرياض+حي+الأندلس+شارع+خالد+بن+الوليد+تقاطع+آل+مفيرج';
            $mapEmbed = $locationSetting && $locationSetting->map_latitude && $locationSetting->map_longitude
                ? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3623.123456789!2d' . $locationSetting->map_longitude . '!3d' . $locationSetting->map_latitude . '!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2efd9f5a2b1f9b%3A0x7d0e0f8f1c8a1e9c!2sKing%20Abdul%20Aziz%20Road%2C%20Al%20Masif%20District%2C%20Riyadh%2013213!5e0!3m2!1sen!2ssa!4v1719522293000!5m2!1sen!2ssa&z=15'
                : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3623.123456789!2d46.7765479!3d24.7438695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2efd9f5a2b1f9b%3A0x7d0e0f8f1c8a1e9c!2sKing%20Abdul%20Aziz%20Road%2C%20Al%20Masif%20District%2C%20Riyadh%2013213!5e0!3m2!1sen!2ssa!4v1719522293000!5m2!1sen!2ssa&z=15';
        @endphp
        <a href="{{ $mapLink }}" target="_blank" class="map-click-overlay" aria-label="Open location in Google Maps">
            <iframe src="{{ $mapEmbed }}" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="White Meteors Elevators - Head Office Location"></iframe>
        </a>
    </section>
</main>
@endsection

@push('scripts')
<script>
// This script is to make the "Request a Quote" buttons work.
// It takes the service name from the button and puts it in the message box.
document.addEventListener('DOMContentLoaded', function() {
    const quoteButtons = document.querySelectorAll('.js-quote-button');
    const messageTextarea = document.querySelector('#comment');
    const contactFormSection = document.querySelector('#contact-form');
    
    // The text that will be pre-filled in the message box.
    // It's defined here to be easily translatable if needed in the future.
    const quoteRequestTemplate = "{{ __('main.contact_quote_template') }}";

    quoteButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault(); 
            const serviceName = this.getAttribute('data-service');
            if (messageTextarea) {
                // Replace the placeholder ':service' with the actual service name.
                messageTextarea.value = quoteRequestTemplate.replace(':service', serviceName);
            }
            if (contactFormSection) {
                contactFormSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                messageTextarea.focus();
            }
        });
    });
});
</script>
@endpush