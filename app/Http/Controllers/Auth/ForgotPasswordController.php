<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request; // Ensure this line is added
use Illuminate\Support\Facades\Cache; // Ensure this line is added
use Illuminate\Support\Facades\Password; // Ensure this line is added

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Send a reset link to the given user.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        // Validate the email address
        $request->validate(['email' => 'required|email']);

        // Get the email address
        $email = $request->email;

        // Generate a unique cache key for each email
        // md5($email) is used to create a unique and secure key based on the email address
        $cacheKey = 'password_reset_cooldown_'.md5($email);
        $cooldownTime = 5 * 60; // 5 minutes in seconds

        // Check if the user is still in the cooldown period
        if (Cache::has($cacheKey)) {
            // Calculate remaining time
            $remainingTime = Cache::getTTL($cacheKey); // Cache::getTTL returns remaining time in seconds
            $minutes = ceil($remainingTime / 60); // Convert seconds to minutes and round up

            // Redirect user with error message
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Please wait '.$minutes.' minutes before requesting another password reset link.']);
        }

        // If not in cooldown period, proceed with sending the link
        // SendsPasswordResetEmails trait provides broker() and sendResetLink() methods
        $response = $this->broker()->sendResetLink(
            $request->only('email')
        );

        // Check the response of sending the link
        if ($response == Password::RESET_LINK_SENT) {
            // If sent successfully, cache the email for 5 minutes
            Cache::put($cacheKey, true, $cooldownTime);

            return back()->with('status', trans($response));
        }

        // If sending failed, redirect user with error message
        return back()->withErrors(
            ['email' => trans($response)]
        );
    }
}
