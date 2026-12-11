<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldForce($request)) {
            URL::forceScheme('https');
        }

        return $next($request);
    }

    public function shouldForce(Request $request): bool
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            return true;
        }

        if (app()->environment('production')) {
            return true;
        }

        return $request->isSecure();
    }
}
