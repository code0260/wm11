<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginSetting;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // Ensure this line is added
use Illuminate\Support\Facades\App; // Ensure this line is added
use Illuminate\Support\Facades\Storage;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Remove or comment out this variable as it's no longer used
     * protected $redirectTo = '/';
     */

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        // Get login settings
        $loginSetting = LoginSetting::first();
        $defaultImage = asset('assets/images/backgrounds/brand-bg.jpg');

        // Determine which image to use
        $loginImage = $defaultImage;
        if ($loginSetting && ! empty($loginSetting->background_image)) {
            $path = ltrim($loginSetting->background_image, '/');
            if (Storage::disk('public')->exists($path)) {
                $loginImage = asset('storage/'.$path);
            }
        }

        return view('auth.login', compact('loginImage'));
    }

    /**
     * This is the main modification
     * This function determines where to redirect the user after successful login
     */
    protected function authenticated(Request $request, $user)
    {
        $locale = App::getLocale(); // Get the current locale

        if ($user->utype === 'ADM') {
            // Redirect admin to their dashboard with locale
            return redirect()->route('admin.index', ['locale' => $locale]);
        }

        // Redirect regular user to their dashboard with locale
        return redirect()->route('user.index', ['locale' => $locale]);
    }

    /**
     * Additional important modification
     * This function ensures logout redirects the user to the home page with the correct locale
     */
    protected function loggedOut(Request $request)
    {
        return redirect()->route('home.index', ['locale' => App::getLocale()]);
    }
}
