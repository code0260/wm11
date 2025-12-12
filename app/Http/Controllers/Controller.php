<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Route;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Constructor to set the application's locale from the route.
     */
    public function __construct()
    {
        // We are using a closure as a middleware to ensure it runs
        // after the route has been matched and the 'locale' parameter is available.
        $this->middleware(function ($request, $next) {
            
            $locale = $request->route('locale');

            if ($locale && in_array($locale, ['en', 'ar'])) {
                App::setLocale($locale);
                URL::defaults(['locale' => $locale]);
            }
            
            return $next($request);
        });
    }
}