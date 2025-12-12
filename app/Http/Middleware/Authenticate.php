<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // Get locale from URL segment, session, or use default
            $locale = $request->segment(1);

            // If locale is not in the URL, try to get it from session or app locale
            if (! in_array($locale, ['en', 'ar'])) {
                $locale = session('locale', app()->getLocale());
                // Validate session locale
                if (! in_array($locale, ['en', 'ar'])) {
                    $locale = config('app.fallback_locale', 'en');
                }
            }

            // Ensure we always return a valid route with locale
            try {
                return route('login', ['locale' => $locale]);
            } catch (\Exception $e) {
                // Fallback in case route generation fails
                return '/'.$locale.'/login';
            }
        }

        return null;
    }
}
