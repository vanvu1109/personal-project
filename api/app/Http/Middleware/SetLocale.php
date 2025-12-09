<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Config;
class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('app_locale', config('app.locale'));
        App::setLocale($locale);
        $languageId = cache()->rememberForever('language_id' .$locale, function () use ($locale) {
            return Language::where('canonical', $locale)->value('id') ?? 1;
        });

        Config::set('app.language_id', $languageId);
        return $next($request);
    } 
}
