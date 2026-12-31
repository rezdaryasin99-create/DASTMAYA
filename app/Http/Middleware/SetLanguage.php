<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
    /** Use the language this visitor chose. Without a choice, use the first language. */
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->session()->get('language', config('dastmaya.first_language')));

        return $next($request);
    }
}
