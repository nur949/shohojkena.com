<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
 public function handle(Request $request, Closure $next): Response
 {
 if (!auth()->check()) {
 return redirect()->route('login');
 }

 $user = auth()->user();

 if ($user->isBlocked()) {
 auth()->logout();
 $request->session()->invalidate();
 $request->session()->regenerateToken();
 return redirect()->route('login')->withErrors([
 'email' => 'Your account has been suspended/blocked.',
 ]);
 }

 if (!$user->isAdmin()) {
 abort(403, 'Unauthorized access to admin panel.');
 }

 return $next($request);
 }
}
