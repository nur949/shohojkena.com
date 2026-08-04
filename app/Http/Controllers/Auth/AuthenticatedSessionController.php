<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cookie;

class AuthenticatedSessionController extends Controller
{
 /**
 * Display the login view.
 */
 public function create(): View
 {
 return view('auth.login');
 }

 /**
 * Handle an incoming authentication request.
 */
  public function store(LoginRequest $request): RedirectResponse|\Illuminate\Http\JsonResponse
  {
  $sessionCart = session('cart', []);

  $request->authenticate();

  $user = auth()->user();
  if ($user) {
  if ($user->isBlocked()) {
  auth()->logout();
  if ($request->wantsJson()) {
  return response()->json([
  'message' => 'Your account has been suspended/blocked. Please contact support.',
  'errors' => ['email' => ['Your account has been suspended/blocked. Please contact support.']]
  ], 422);
  }
  return redirect()->back()->withErrors([
  'email' => 'Your account has been suspended/blocked. Please contact support.',
  ]);
  }
  $user->update([
  'last_login_at' => now(),
  'last_login_ip' => $request->ip(),
  ]);
  }

  $request->session()->regenerate();

  if (!empty($sessionCart)) {
  session(['cart' => $sessionCart]);
  }

  mergeSessionCartIntoDatabase();

  $redirectUrl = ($user && $user->is_admin) ? route('admin.dashboard') : route('account.dashboard');

  if ($request->wantsJson()) {
  $jsonResponse = response()->json([
  'success' => true,
  'redirect_url' => $redirectUrl,
  ]);
  $jsonResponse->headers->set('X-LiteSpeed-Cache-Control', 'no-cache, purgeall');
  return $jsonResponse;
  }

  $response = redirect()->intended($redirectUrl);
  $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
  $response->headers->set('Pragma', 'no-cache');
  $response->headers->set('X-LiteSpeed-Cache-Control', 'no-cache, purgeall');

  return $response;
  }

  /**
  * Destroy an authenticated session.
  */
    public function destroy(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        // Guard against background prefetch requests logging out users prematurely
        $purpose = strtolower(
            ($request->header('Purpose') ?? '') . 
            ($request->header('Sec-Purpose') ?? '') . 
            ($request->header('X-Purpose') ?? '') . 
            ($request->header('X-Moz') ?? '')
        );
        if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'preview')) {
            return redirect('/');
        }

        // 1. Unconditionally logout Web guard and default Auth
        try {
            $recaller = Auth::guard('web')->getRecallerName();
            Auth::guard('web')->logout();
            Auth::logout();
            
            if (!empty($recaller)) {
                Cookie::queue(Cookie::forget($recaller));
            }
        } catch (\Throwable $e) {
            // Ensure logout proceeds even if exception occurs
        }

        // 2. Invalidate session data & regenerate token
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->wantsJson() || $request->ajax()) {
            $jsonResponse = response()->json([
                'success' => true,
                'redirect_url' => '/',
            ]);
            $jsonResponse->headers->set('X-LiteSpeed-Cache-Control', 'no-cache, purgeall');
            return $jsonResponse;
        }

        $response = redirect('/');
        $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('X-LiteSpeed-Cache-Control', 'no-cache, purgeall');

        if (!empty($recaller)) {
            $response->withCookie(Cookie::forget($recaller));
        }

        return $response;
    }
}
