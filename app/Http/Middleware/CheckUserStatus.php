<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon; // Import Carbon for date comparison

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Condition 1: Check if the 'status' is 'inactive'
            if ($user->status === 'inactive') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                        $locale = $request->segment(1);
                        if (!in_array($locale, ['en', 'ar'])) {
                            $locale = config('app.fallback_locale', 'en');
                        }
                        return redirect()->route('login', ['locale' => $locale])->with('error', 'Your account is currently inactive. Please contact support.');
            }

            // Condition 2: Check if 'account_expires_at' is set and is in the past
            // Before using lessThan(), ensure it's a Carbon object
            if ($user->account_expires_at) { // First verify the value is not null
                try {
                    // Attempt to convert to Carbon
                    $expiresAt = Carbon::parse($user->account_expires_at);

                    // Now use lessThan() on the converted Carbon object
                    if ($expiresAt->lessThan(Carbon::now())) {
                        // Optionally, set user status to inactive if expired (good for data consistency)
                        if ($user->status !== 'inactive') {
                            $user->status = 'inactive';
                            $user->save();
                        }

                        Auth::logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                        $locale = $request->segment(1);
                        if (!in_array($locale, ['en', 'ar'])) {
                            $locale = config('app.fallback_locale', 'en');
                        }
                        return redirect()->route('login', ['locale' => $locale])->with('error', 'Your account has expired. Please renew your contract or contact support.');
                    }
                } catch (\Exception $e) {
                    // If an error occurs in conversion (value is not a valid date), we can log the error
                    // or simply ignore this condition and allow access
                    // For now, we'll just let it pass if the date is malformed, or you can log $e
                    \Log::warning('Malformed account_expires_at for user ID ' . $user->id . ': ' . $user->account_expires_at);
                }
            }
        }

        return $next($request);
    }
}