<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ServiceWorkerHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('build/sw.js')) {
            $response->headers->set('Service-Worker-Allowed', '/');
        }

        return $response;
    }
}