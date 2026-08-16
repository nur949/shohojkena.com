<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
 ->withRouting(
 web: __DIR__.'/../routes/web.php',
 commands: __DIR__.'/../routes/console.php',
 health: '/up',
 )
 ->withMiddleware(function (Middleware $middleware): void {
 $middleware->alias([
 'admin' => \App\Http\Middleware\AdminMiddleware::class,
 'permission' => \App\Http\Middleware\CheckPermission::class,
 ]);

 $middleware->validateCsrfTokens(except: [
 'ai-chat',
 'logout',
 'admin/optimization/*',
 'admin/optimization',
 ]);

 // Apply security headers (prepended so it overrides headers after StartSession) and global rate limiter
 $middleware->prependToGroup('web', \App\Http\Middleware\SecurityHeaders::class);
 $middleware->appendToGroup('web', 'throttle:global');

 // Trust all proxies (necessary for Cloudflare/load balancers to report correct client IPs)
 $middleware->trustProxies(at: '*');
 })
 ->withExceptions(function (Exceptions $exceptions): void {
 $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
 if ($request->is('logout') || $request->routeIs('logout')) {
 \Illuminate\Support\Facades\Auth::guard('web')->logout();
 \Illuminate\Support\Facades\Auth::logout();
 if ($request->hasSession()) {
 $request->session()->invalidate();
 $request->session()->regenerateToken();
 }
 $response = redirect('/');
 $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
 $response->headers->set('X-LiteSpeed-Cache-Control', 'no-cache, purgeall');
 return $response;
 }
 });
 })->create();
