<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Session-free request forgery protection for public endpoints such as the compressor: only requests sent by our own
 * pages are accepted, judged by the browser's Sec-Fetch-Site header or, for browsers without it, the Origin header.
 */
class RequireSameOrigin
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($this->isSameOrigin($request), 403, 'Requests must come from this website.');

        return $next($request);
    }

    private function isSameOrigin(Request $request): bool
    {
        $fetchSite = $request->header('Sec-Fetch-Site');

        if ($fetchSite !== null) {
            return $fetchSite === 'same-origin';
        }

        $origin = $request->header('Origin');

        return $origin !== null && rtrim($origin, '/') === $request->getSchemeAndHttpHost();
    }
}
