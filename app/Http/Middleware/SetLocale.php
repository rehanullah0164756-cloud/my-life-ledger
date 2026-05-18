<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Priority: session → user preference → default
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } elseif (auth()->check() && auth()->user()->locale) {
            $locale = auth()->user()->locale;
        } else {
            $locale = config('app.locale', 'en');
        }

        // Only allow supported locales
        if (!in_array($locale, ['en', 'ur'])) {
            $locale = 'en';
        }

        App::setLocale($locale);

        // Set RTL direction for Urdu
        view()->share('isRtl', $locale === 'ur');
        view()->share('currentLocale', $locale);

        return $next($request);
    }
}
