<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // First priority: Check if locale is in query parameter (manual URL change)
        if ($request->has('locale')) {
            $locale = $request->query('locale');
            if (in_array($locale, ['en', 'ar', 'ur', 'fa', 'hi'])) {
                session(['locale' => $locale]);
                App::setLocale($locale);
            }
        }
        // Second priority: Use session locale
        elseif (session()->has('locale')) {
            App::setLocale(session('locale'));
        }

        return $next($request);
    }
}
