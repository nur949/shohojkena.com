<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
 /**
 * Handle an incoming request.
 *
 * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
 */
 public function handle(Request $request, Closure $next): Response
 {
 $response = $next($request);

 // Prevent Clickjacking
 $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

 // Prevent MIME Sniffing
 $response->headers->set('X-Content-Type-Options', 'nosniff');

 // Enable XSS protection filter in older browsers
 $response->headers->set('X-XSS-Protection', '1; mode=block');

 // Referrer Information Policy
 $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

 // Control browser features/permissions
 $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

 // Enforce HTTPS HSTS if secure connection is active
 if ($request->secure() || $request->header('X-Forwarded-Proto') === 'https') {
 $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
 }

 // LiteSpeed Full-Page Cache Header for GET requests
 if ($request->isMethod('GET')) {
 if (auth()->check() || $request->is('admin*', 'account*', 'cart*', 'checkout*', 'wishlist*', 'login*', 'register*', 'logout*', 'password*', 'reset-password*')) {
 $response->headers->set('X-LiteSpeed-Cache-Control', 'no-cache, no-store, must-revalidate, private');
 $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, private');
 $response->headers->set('Pragma', 'no-cache');
 } else {
 $response->headers->set('X-LiteSpeed-Cache-Control', 'public, max-age=1800');
 }
 }

 return $response;
 }
}
