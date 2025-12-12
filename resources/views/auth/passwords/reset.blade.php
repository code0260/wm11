@extends('layouts.app')

{{-- This should be your main public-facing layout, the same one used by your login page --}}

@section('title', 'Create New Password')

@push('styles')
{{-- We use the same styles from the login and email request pages for consistency --}}
<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: 'Jost', sans-serif;
        background-color: #f8f9fa;
    }
    .login-container {
        display: flex;
        height: 100vh;
        width: 100%;
    }
    .brand-section {
        flex-basis: 55%;
        background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1521790797524-1248c8a7c3f2?q=80&w=1974&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 4rem;
        text-align: left;
    }
    .slogan-container {
        max-width: 500px;
    }
    .slogan {
        font-size: 4rem;
        font-weight: 600;
        line-height: 1.2;
    }
    .slogan-line {
        width: 80px;
        height: 4px;
        background-color: #A52A2A; /* Brand Red */
    }
    .footer-info {
        font-size: 0.9rem;
        opacity: 0.8;
    }
    .login-section {
        flex-basis: 45%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
    }
    .login-card {
        width: 100%;
        max-width: 420px;
        padding: 2rem;
    }
    .login-card .title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #212529;
    }
    .login-card .subtitle {
        color: #6c757d;
        margin-bottom: 2rem;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-input {
        width: 100%;
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ced4da;
        font-size: 1rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus {
        outline: none;
        border-color: #A52A2A;
        box-shadow: 0 0 0 3px rgba(165, 42, 42, 0.2);
    }
    .btn-brand {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background-color: #A52A2A;
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-brand:hover {
        background-color: #842222; /* Darker red */
    }

    /* === START: RESPONSIVE FIX === */
    @media (max-width: 992px) {
        .login-container {
            /* On smaller screens, the container can have a natural height */
            height: auto;
            min-height: 100vh;
        }
        .brand-section {
            /* Hide the large image section on tablets and mobile phones */
            display: none;
        }
        .login-section {
            /* Make the form section take up the full width */
            flex-basis: 100%;
            padding: 2rem 1rem; /* Adjust padding for smaller screens */
        }
    }
    /* === END: RESPONSIVE FIX === */

</style>
@endpush

@section('content')
<div class="login-container">
    <div class="brand-section">
        <div class="slogan-container">
            <h1 class="slogan">{{ __('main.auth_slogan_new_key') }}</h1>
            <div class="slogan-line"></div>
        </div>
        <div class="footer-info">
            &copy; {{ date('Y') }} {{ __('main.company_name') }}. {{ __('main.all_rights_reserved') }}
        </div>
    </div>

    <div class="login-section">
        <div class="login-card">
            <h2 class="title">{{ __('main.auth_set_new_password') }}</h2>
            <p class="subtitle">{{ __('main.auth_set_new_password_subtitle') }}</p>

            <form method="POST" action="{{ route('password.update', ['locale' => app()->getLocale()]) }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <input id="email" type="email" class="form-input @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus placeholder="{{ __('main.auth_email') }}">
                    @error('email')
                        <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <input id="password" type="password" class="form-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="{{ __('main.auth_new_password') }}">
                    @error('password')
                        <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <input id="password-confirm" type="password" class="form-input" name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('main.auth_confirm_password') }}">
                </div>

                <button type="submit" class="btn-brand">{{ __('main.auth_reset_password_btn') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection