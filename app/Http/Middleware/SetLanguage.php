<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\LanguageService;

class SetLanguage
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if language is set in session
        $lang = LanguageService::getCurrent();
        app()->setLocale($lang);

        // Set language from query parameter if provided
        if ($request->has('lang')) {
            LanguageService::set($request->get('lang'));
            app()->setLocale($request->get('lang'));
        }

        return $next($request);
    }
}
