<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\LanguageService;

class ApiLanguageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get language from request parameter, default to 'en'
        $lang = $request->input('lang', 'en');
        
        // Validate language (only 'en' or 'ar')
        if (!in_array($lang, ['en', 'ar'])) {
            $lang = 'en';
        }
        
        // Set language
        LanguageService::set($lang);
        app()->setLocale($lang);
        
        return $next($request);
    }
}
