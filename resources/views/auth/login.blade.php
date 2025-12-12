@extends('layouts.app')

@push('styles')
    {{-- Google Fonts: Jost --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome for Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            /* Brand Colors from Design Brief */
            --wm-red: #A52A2A;
            --wm-red-dark: #7A1F1F;
            --wm-dark-gray: #212529;
            --wm-body-text: #555555;
            --wm-light-gray: #f8f9fa;
            --wm-white: #FFFFFF;
            --wm-border-color: #e5e7eb;
        }

        body {
            font-family: 'Jost', sans-serif;
            background-color: var(--wm-light-gray);
        }

        .login-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Left Section (Brand Impact) */
        .brand-section {
            width: 50%;
            background-image: linear-gradient(to right, rgba(122, 31, 31, 0.85), rgba(122, 31, 31, 0.1)), url('{{ $loginImage }}');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px;
            color: var(--wm-white);
        }

        .brand-section .logo img {
            max-width: 180px; /* Adjust as needed */
            filter: brightness(0) invert(1); /* Makes a black logo white */
        }

        .brand-section .slogan-container {
            text-align: left;
            padding-left: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-section .slogan {
            font-size: 42px;
            font-weight: 600; /* SemiBold */
            line-height: 1.3;
            max-width: 400px;
            color: #ffffff !important; /* Always white, regardless of theme */
        }

        .brand-section .slogan-line {
            width: 40px;
            height: 2px;
            background-color: var(--wm-red);
            margin-top: 1rem;
        }

        .brand-section .footer-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
        }

        .brand-section .lang-toggle {
            cursor: pointer;
            font-weight: 500;
        }

        /* Right Section (Login Form) */
        .login-section {
            width: 50%;
            background-color: var(--wm-light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-card {
            background-color: var(--wm-white);
            border: 1px solid var(--wm-border-color);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            padding: 48px;
            border-radius: 16px;
            width: 100%;
            max-width: 400px;
        }

        .login-card .title {
            font-size: 28px;
            font-weight: 700;
            color: var(--wm-dark-gray);
            margin-bottom: 0.5rem;
        }

        .login-card .subtitle {
            font-size: 16px;
            color: var(--wm-body-text);
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-input {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--wm-border-color);
            border-radius: 10px;
            font-family: 'Jost', sans-serif;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input::placeholder {
            color: var(--wm-body-text);
            opacity: 0.7;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--wm-red-dark);
            box-shadow: 0 0 0 3px rgba(122, 31, 31, 0.1);
        }

        .forgot-password-link {
            text-align: center;
            margin-top: -0.75rem;
            margin-bottom: 1.25rem;
        }
        .forgot-password-link a {
            font-size: 14px;
            color: var(--wm-body-text);
            text-decoration: none;
        }
        .forgot-password-link a:hover {
            color: var(--wm-red);
            text-decoration: underline;
        }

        .btn-brand {
            width: 100%;
            padding: 14px;
            background-color: var(--wm-red);
            color: var(--wm-white);
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.2s;
            box-shadow: 0 4px 15px -5px rgba(165, 42, 42, 0.4);
        }
        .btn-brand:hover {
            background-color: var(--wm-red-dark);
            transform: translateY(-2px);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: var(--wm-body-text);
            font-size: 14px;
            margin: 2rem 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--wm-border-color);
        }
        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }



        /* Responsive */
        @media (max-width: 992px) {
            .brand-section {
                display: none;
            }
            .login-section {
                width: 100%;
                padding: 1.5rem;
            }
        }

        /* Mobile Optimizations */
        @media (max-width: 767px) {
            .login-container {
                min-height: 100vh;
            }

            .login-section {
                padding: 1rem;
                align-items: flex-start;
                padding-top: 2rem;
            }

            .login-card {
                padding: 32px 24px;
                border-radius: 12px;
                max-width: 100%;
            }

            .login-card .title {
                font-size: 1.75rem;
                margin-bottom: 0.5rem;
            }

            .login-card .subtitle {
                font-size: 0.95rem;
                margin-bottom: 1.5rem;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            .form-input {
                padding: 16px;
                font-size: 16px; /* Prevent iOS zoom */
                border-radius: 8px;
            }

            .btn-brand {
                padding: 16px;
                font-size: 1rem;
                border-radius: 8px;
            }

            .forgot-password-link {
                margin-top: -0.5rem;
                margin-bottom: 1rem;
            }

            .forgot-password-link a {
                font-size: 0.9rem;
            }

            .divider {
                margin: 1.5rem 0;
                font-size: 0.85rem;
            }

            .text-center .btn {
                width: 100%;
                padding: 12px 20px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 575px) {
            .login-card {
                padding: 28px 20px;
            }

            .login-card .title {
                font-size: 1.6rem;
            }

            .form-input {
                padding: 14px;
            }

            .btn-brand {
                padding: 14px;
            }
        }

    </style>
@endpush

@section('content')
<div class="login-container">

    <div class="brand-section">
        <div class="slogan-container">
            <h1 class="slogan">{{ __('main.auth_slogan') }}</h1>
            <div class="slogan-line"></div>
        </div>
        <div class="footer-info">
            <div class="lang-toggle">
                &copy; {{ date('Y') }} {{ __('main.company_name') }}. {{ __('main.all_rights_reserved') }}
            </div>
        </div>
    </div>

    <div class="login-section">
        <div class="login-card">
            @if (session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('status'))
                <div class="alert alert-success mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <h2 class="title">{{ __('main.auth_login_title') }}</h2>
            <p class="subtitle">{{ __('main.auth_login_subtitle') }}</p>

            <form method="POST" action="{{ route('login', ['locale' => app()->getLocale()]) }}">
                @csrf

                <div class="form-group">
                    <input id="email" type="email" class="form-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="{{ __('main.auth_email') }}">
                    @error('email')
                        <span class="text-danger" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <input id="password" type="password" class="form-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="{{ __('main.auth_password') }}">
                    @error('password')
                        <span class="text-danger" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                @if (Route::has('password.request'))
                <div class="forgot-password-link">
                    {{-- إضافة ID للرابط لتسهيل الوصول إليه بالـ JS --}}
                    <a href="{{ route('password.request', ['locale' => app()->getLocale()]) }}" id="forgotPasswordLink">{{ __('main.auth_forgot_password') }}</a>
                    {{-- عنصر لعرض العداد التنازلي --}}
                    <span id="cooldownTimer" style="display: none; color: var(--wm-body-text); font-size: 14px; margin-left: 10px;"></span>
                </div>
                @endif

                <button type="submit" class="btn-brand">{{ __('main.auth_signin_btn') }}</button>
            </form>

            <div class="divider">{{ __('main.auth_setup_info') }}</div>

            <div class="text-center mt-3">
               <a href="{{ route('home.contact', ['locale' => app()->getLocale()]) }}?comment={{ urlencode(__('main.auth_create_account_message')) }}#comment" class="btn btn-outline-secondary" style="padding: 10px 24px; border-radius: 8px; font-weight: 500;">
                <i class="fas fa-envelope"></i> {{ __('main.auth_create_account_btn') }}
               </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');
    const cooldownTimerSpan = document.getElementById('cooldownTimer');
    const cooldownDuration = 5 * 60 * 1000; // 5 دقائق بالمللي ثانية

    function updateCooldown() {
        const lastSentTime = localStorage.getItem('lastPasswordResetRequest');

        if (lastSentTime) {
            const timeElapsed = Date.now() - parseInt(lastSentTime);
            const timeLeft = cooldownDuration - timeElapsed;

            if (timeLeft > 0) {
                // لا يزال في فترة التهدئة
                forgotPasswordLink.style.pointerEvents = 'none'; // تعطيل الرابط
                forgotPasswordLink.style.opacity = '0.6';
                cooldownTimerSpan.style.display = 'inline';

                const minutes = Math.floor(timeLeft / (60 * 1000));
                const seconds = Math.floor((timeLeft % (60 * 1000)) / 1000);
                cooldownTimerSpan.textContent = `(${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')})`;

                setTimeout(updateCooldown, 1000); // تحديث كل ثانية
            } else {
                // انتهت فترة التهدئة
                forgotPasswordLink.style.pointerEvents = 'auto'; // تفعيل الرابط
                forgotPasswordLink.style.opacity = '1';
                cooldownTimerSpan.style.display = 'none';
                localStorage.removeItem('lastPasswordResetRequest');
            }
        }
    }

    // عند النقر على الرابط
    forgotPasswordLink.addEventListener('click', function(event) {
        // نتحقق مرة أخرى في الـ frontend قبل السماح بالإرسال
        const lastSentTime = localStorage.getItem('lastPasswordResetRequest');
        if (lastSentTime && (Date.now() - parseInt(lastSentTime) < cooldownDuration)) {
            event.preventDefault(); // منع الإرسال إذا كان العداد نشطًا
            // يمكن هنا عرض رسالة للمستخدم إذا لزم الأمر، لكن العداد سيظهر بالفعل
        } else {
            // سجل وقت الإرسال عند النقر، حتى لو تم منع الإرسال بواسطة Backend لاحقًا
            // لأننا نريد تعطيل الزر فوراً في الـ frontend
            localStorage.setItem('lastPasswordResetRequest', Date.now().toString());
            updateCooldown(); // ابدأ العداد التنازلي
        }
    });

    // تحقق من العداد عند تحميل الصفحة
    updateCooldown();

    // إذا كانت هناك رسالة نجاح من Laravel (رسالة تم إرسال الرابط)، قم بتفعيل العداد التنازلي
    @if (session('status'))
        localStorage.setItem('lastPasswordResetRequest', Date.now().toString());
        updateCooldown();
    @endif
});
</script>
@endpush
@endsection