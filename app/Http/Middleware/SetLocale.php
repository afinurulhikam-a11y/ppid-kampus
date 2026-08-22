<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get locale from URL segment
        $locale = $request->segment(1);
        
        // List of supported locales
        $supportedLocales = ['id', 'en', 'zh', 'ar'];
        
        // If locale is in supported list, set it
        if (in_array($locale, $supportedLocales)) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        } else {
            // Use session locale or default to Indonesian
            $locale = Session::get('locale', 'id');
            App::setLocale($locale);
        }
        
        return $next($request);
    }
}
