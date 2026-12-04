<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys((array) config('localization.locales', ['bn' => 'বাংলা']));
        $locale = $request->session()->get('locale', config('localization.default'));

        if (! in_array($locale, $supported, true)) {
            $locale = config('localization.default');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
