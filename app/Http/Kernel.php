<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, string>
     */
    protected $middleware = [
        // Global middleware typically provided by the framework directly.
        // If your project is older and these cause "Undefined type" errors,
        // you might need to comment them out or adjust based on specific older Laravel versions.
        // For now, we'll assume the Illuminate versions work globally.
        // \Illuminate\Foundation\Http\Middleware\TrustProxies::class,
        // \Illuminate\Http\Middleware\PreventRequestsDuringMaintenance::class,
        // \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        // \Illuminate\Foundation\Http\Middleware\TrimStrings::class,
        // \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \App\Http\Middleware\SecurityHeaders::class, // Security Headers for v2.0
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, string>>
     */
    protected $middlewareGroups = [
        'web' => [
            // These are essential for the 'web' group.
            // Using Illuminate namespace as these files are not in App\Http\Middleware for your project.
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class, // Points to framework's CSRF
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or individual routes.
     *
     * @var array<string, string>
     */
    protected $routeMiddleware = [
        // Basic Authentication and Guest Middleware (pointing to framework's versions)
        'auth' => \App\Http\Middleware\Authenticate::class, // Custom Authenticate middleware with locale support
        'guest' => \Illuminate\Auth\Middleware\RedirectIfAuthenticated::class, // Points to framework's RedirectIfAuthenticated

        // Other standard framework middleware (often used in resourceful routes, etc.)
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // Your custom application-specific middleware (which we know exist in your app/Http/Middleware)
        'auth.admin' => \App\Http\Middleware\AuthAdmin::class, // Your custom admin check
        'check.status' => \App\Http\Middleware\CheckUserStatus::class, // The new middleware for user status
    ];
}
