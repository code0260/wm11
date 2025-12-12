<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Support\Facades\App; // Ensure this line is added

class VerificationController extends Controller
{
    use VerifiesEmails;

    /**
     * We replaced the variable with a dynamic function
     */
    protected function redirectTo()
    {
        return route('home.index', ['locale' => App::getLocale()]);
    }

    public function __construct()
    {
        parent::__construct();
        $this->middleware('auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}