<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\App; // Ensure this line is added

class RegisterController extends Controller
{
    use RegistersUsers;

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
        $this->middleware('guest');
    }

    // ... باقي الدوال (validator, create) تبقى كما هي
    protected function validator(array $data) { /* ... */ }
    protected function create(array $data) { /* ... */ }
}