<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
 /**
 * Display the registration view.
 */
 public function create(): View
 {
 return view('auth.register');
 }

 /**
 * Handle an incoming registration request.
 *
 * @throws ValidationException
 */
  public function store(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
  {
  $request->validate([
  'name' => ['required', 'string', 'max:255'],
  'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
  'password' => ['required', 'confirmed', Rules\Password::defaults()],
  ]);

  $sessionCart = session('cart', []);

  $user = User::create([
  'name' => trim($request->name),
  'email' => strtolower(trim($request->email)),
  'password' => Hash::make($request->password),
  'role' => User::ROLE_CUSTOMER,
  'status' => true,
  'is_admin' => false,
  ]);

  event(new Registered($user));

  Auth::login($user);

  if (!empty($sessionCart)) {
  session(['cart' => $sessionCart]);
  }

  mergeSessionCartIntoDatabase();

  $redirectUrl = route('account.dashboard');

  if ($request->wantsJson()) {
  return response()->json([
  'success' => true,
  'redirect_url' => $redirectUrl,
  ]);
  }

  return redirect($redirectUrl);
  }
}
