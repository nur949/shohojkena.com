<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class OAuthController extends Controller
{
 /**
 * Redirect the user to the provider authentication page.
 *
 * @param string $provider
 * @return RedirectResponse|\Symfony\Component\HttpFoundation\RedirectResponse
 */
 public function redirect(string $provider)
 {
 if (!in_array($provider, ['google', 'facebook'])) {
 abort(404);
 }

 return Socialite::driver($provider)->redirect();
 }

 /**
 * Obtain the user information from the provider and log them in.
 *
 * @param string $provider
 * @return RedirectResponse
 */
 public function callback(string $provider): RedirectResponse
 {
 if (!in_array($provider, ['google', 'facebook'])) {
 abort(404);
 }

 try {
 // Get user information from Socialite
 $socialUser = Socialite::driver($provider)->user();
 } catch (\Exception $e) {
 \Illuminate\Support\Facades\Log::error("Social login failed for {$provider}: " . $e->getMessage());
 return redirect()->route('login')->withErrors([
 'email' => "Authentication with " . ucfirst($provider) . " failed. Please try again.",
 ]);
 }

 if (!$socialUser->getEmail()) {
 return redirect()->route('login')->withErrors([
 'email' => "Could not retrieve email address from " . ucfirst($provider) . ". Please sign up using a regular account.",
 ]);
 }

 // 1. Search for existing user with this Social ID
 $user = User::where("{$provider}_id", $socialUser->getId())->first();

 if (!$user) {
 // 2. Search for existing user with the same email
 $user = User::where('email', $socialUser->getEmail())->first();

 if ($user) {
 // Link account if email matches
 $user->update([
 "{$provider}_id" => $socialUser->getId(),
 'avatar' => $user->avatar ?: $socialUser->getAvatar(),
 ]);
 } else {
 // 3. Register a new user
 $user = User::create([
 'name' => $socialUser->getName() ?? explode('@', $socialUser->getEmail())[0],
 'email' => $socialUser->getEmail(),
 "{$provider}_id" => $socialUser->getId(),
 'avatar' => $socialUser->getAvatar(),
 'password' => null, // No password, signed up via OAuth
 'role' => User::ROLE_CUSTOMER,
 'status' => true,
 ]);
 }
 }

 // Check if user is blocked before logging in
 if ($user->isBlocked()) {
 return redirect()->route('login')->withErrors([
 'email' => 'Your account has been suspended/blocked.',
 ]);
 }

 // Log the user in
 Auth::login($user, true);

 // Update login metadata
 $user->update([
 'last_login_at' => now(),
 'last_login_ip' => request()->ip(),
 ]);

 return redirect()->intended(route('dashboard'))->with('success', 'Logged in successfully via ' . ucfirst($provider));
 }
}
