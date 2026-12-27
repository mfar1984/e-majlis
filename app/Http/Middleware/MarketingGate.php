<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mod penyelenggaraan dan bahasa yang dimatikan, kedua-duanya ditetapkan dalam panel admin.
 */
class MarketingGate
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = strtok((string) $request->route()->getName(), '.');

        if (config('site.maintenance')) {
            app()->setLocale($locale);

            return response()->view('errors.503', [], 503, ['Retry-After' => 600, 'Cache-Control' => 'no-store']);
        }

        if (! isset(site_locales()[$locale])) {
            app()->setLocale($locale);

            return redirect()->to(lcurrent('ms'));
        }

        return $next($request);
    }
}
