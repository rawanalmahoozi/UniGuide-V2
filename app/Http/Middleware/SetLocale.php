<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Applies the language the visitor picked (English or Arabic), stored in the session. */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', config('app.locale'));
        if (in_array($locale, ['en', 'ar'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
