<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    private const ALLOWED_LOCALES = ['id', 'en'];
    private const ALLOWED_MODES = ['business', 'technical'];

    public function handle(Request $request, Closure $next): Response
    {
        $requested = $request->query('lang');
        if (is_string($requested) && in_array($requested, self::ALLOWED_LOCALES, true)) {
            $request->session()->put('locale', $requested);
        }

        $locale = $request->session()->get('locale', config('app.locale', 'id'));
        if (! is_string($locale) || ! in_array($locale, self::ALLOWED_LOCALES, true)) {
            $locale = 'id';
        }
        App::setLocale($locale);

        $requestedMode = $request->query('view_mode');
        if (is_string($requestedMode) && in_array($requestedMode, self::ALLOWED_MODES, true)) {
            $request->session()->put('view_mode', $requestedMode);
        }

        $viewMode = $request->session()->get('view_mode', 'business');
        if (! is_string($viewMode) || ! in_array($viewMode, self::ALLOWED_MODES, true)) {
            $viewMode = 'business';
        }

        $user = $request->user();
        $isSalesUser = $user !== null && ($user->role ?? '') === 'sales';

        View::share('viewMode', $viewMode);
        View::share('isTechnicalMode', $viewMode === 'technical');
        View::share('isSalesUser', $isSalesUser);

        return $next($request);
    }
}
