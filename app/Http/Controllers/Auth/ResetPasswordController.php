<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\App; // Ensure this line is added

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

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
    }
}