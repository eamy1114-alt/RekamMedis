<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $isInlineMedicalAttachment = $request->routeIs('rekam-medis.file.view');
        $frameAncestors = $isInlineMedicalAttachment ? "'self'" : "'none'";
        $connectSources = ["'self'"];
        $pusherHost = config('broadcasting.connections.pusher.options.ws_host');
        $pusherPort = config('broadcasting.connections.pusher.options.port');
        $pusherScheme = config('broadcasting.connections.pusher.options.scheme');

        if (config('broadcasting.default') === 'pusher' && filled($pusherHost)) {
            $webSocketScheme = $pusherScheme === 'https' ? 'wss' : 'ws';
            $connectSources[] = $webSocketScheme.'://'.$pusherHost.($pusherPort ? ':'.$pusherPort : '');
        }

        $response->headers->remove('X-Powered-By');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', $isInlineMedicalAttachment ? 'SAMEORIGIN' : 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; font-src 'self' data:; connect-src ".implode(' ', $connectSources)."; frame-src 'self' data:; frame-ancestors {$frameAncestors}; base-uri 'self'; form-action 'self'"
        );

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
