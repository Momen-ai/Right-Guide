<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle($request, Closure $next)
    {


        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } elseif ($request->hasHeader('Accept-Language')) {
            $locale = $request->header('Accept-Language');
            if (in_array($locale, ['ar', 'en'])) {
                App::setLocale($locale);
            }
        }


        return $next($request);
    }
}



