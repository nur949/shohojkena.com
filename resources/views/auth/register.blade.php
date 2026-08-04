<!DOCTYPE html>
<html lang="en" class="h-full overflow-y-scroll">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>Register - {{ getSetting('site_name', 'ShohojKena') }}</title>

 <!-- Fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

 <!-- Scripts / Styles -->
 @vite(['resources/css/app.css', 'resources/js/app.js'])
 
 <style>
 html { scrollbar-gutter: stable; overflow-y: scroll; }
 body { font-family: 'Poppins', sans-serif; }
 </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center p-4 antialiased relative bg-stone-900 overflow-x-hidden">
 
 <!-- Fixed Full Screen Background Image (Unzoomed & Centered) -->
 <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
 <img src="{{ asset('background.webp') }}" alt="Background" class="w-full h-full object-cover object-center">
 <div class="absolute inset-0 bg-stone-950/40 backdrop-blur-[1px]"></div>
 </div>

 <div class="w-full max-w-[400px] space-y-6 my-auto py-6 relative z-10">
 <!-- Back Link to Home -->
 <div class="flex justify-start pl-1">
 <a href="/" class="inline-flex items-center gap-1.5 text-stone-800 bg-white/90 hover:bg-white backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/60 shadow-sm transition-all font-semibold text-xs uppercase tracking-wider">
 <svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
 <span>Back to Home</span>
 </a>
 </div>

 <!-- Form Card Container -->
 <div class="bg-white/95 backdrop-blur-md border border-white/60 rounded-3xl shadow-2xl p-6 sm:p-8 md:p-10 space-y-6"
 x-data="{
 name: '',
 email: '',
 password: '',
 password_confirmation: '',
 errors: {},
 loading: false,
 errorMessage: '',
 async submitForm() {
 this.loading = true;
 this.errors = {};
 this.errorMessage = '';
 
 try {
 const response = await fetch('{{ route('register') }}', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
 'Accept': 'application/json'
 },
 body: JSON.stringify({
 name: this.name,
 email: this.email,
 password: this.password,
 password_confirmation: this.password_confirmation
 })
 });
 
 const data = await response.json().catch(() => ({}));

 if (response.ok) {
 window.location.href = data.redirect_url || response.url || '/account';
 } else if (response.status === 422) {
 this.errors = data.errors || {};
 if (data.message && !Object.keys(this.errors).length) {
 this.errorMessage = data.message;
 }
 } else if (response.status === 419) {
 this.errorMessage = 'Session expired. Reloading page...';
 setTimeout(() => window.location.reload(), 1000);
 } else {
 this.errorMessage = data.message || 'Registration failed. Please check your information.';
 }
 } catch (error) {
 this.errorMessage = 'Something went wrong. Please try again.';
 } finally {
 this.loading = false;
 }
 }
 }"
 >
 <!-- Logo & Title Section -->
 <div class="space-y-2">
 <div class="text-left">
 <span class="text-lg font-black text-stone-900 tracking-tight">
 SHOHOJ<span class="text-rose-500">KENA</span>
 </span>
 </div>

 <div class="pb-1">
 <h2 class="text-xl font-bold text-stone-855">Register</h2>
 <p class="text-xs text-stone-500 mt-1">Create an account to start shopping and track your orders.</p>
 </div>
 </div>

 <!-- Global Error Banner -->
 <div x-show="errorMessage" x-transition
 class="p-3 rounded-xl bg-rose-50 border border-rose-100 text-xs font-medium text-rose-600 flex items-start gap-2 shadow-sm"
 style="display: none;"
 >
 <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
 </svg>
 <span x-text="errorMessage"></span>
 </div>

 <!-- Form -->
 <form @submit.prevent="submitForm()" class="space-y-4">
 @csrf

 <!-- Name Input -->
 <div>
 <label for="name" class="block text-xs font-semibold text-stone-700 mb-1.5">Full Name</label>
 <input id="name" 
 type="text" 
 x-model="name"
 required 
 class="w-full px-3.5 py-2 text-sm border border-stone-200 rounded-xl focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all placeholder-stone-400 bg-stone-50/50 text-stone-800 font-medium"
 placeholder="Enter your full name"
 >
 <p x-show="errors.name" x-text="errors.name ? errors.name[0] : ''" class="text-xs text-rose-500 mt-1" style="display: none;"></p>
 </div>

 <!-- Email Input -->
 <div>
 <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">Email Address</label>
 <input id="email" 
 type="email" 
 x-model="email"
 required 
 class="w-full px-3.5 py-2 text-sm border border-stone-200 rounded-xl focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all placeholder-stone-400 bg-stone-50/50 text-stone-800 font-medium"
 placeholder="Enter your email"
 >
 <p x-show="errors.email" x-text="errors.email ? errors.email[0] : ''" class="text-xs text-rose-500 mt-1" style="display: none;"></p>
 </div>

 <!-- Password Input -->
 <div>
 <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">Password</label>
 <input id="password" 
 type="password" 
 x-model="password"
 required 
 class="w-full px-3.5 py-2 text-sm border border-stone-200 rounded-xl focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all placeholder-stone-400 bg-stone-50/50 text-stone-800 font-medium"
 placeholder="Create a password"
 >
 <p x-show="errors.password" x-text="errors.password ? errors.password[0] : ''" class="text-xs text-rose-500 mt-1" style="display: none;"></p>
 </div>

 <!-- Confirm Password Input -->
 <div x-data="{ show: false }">
 <label for="password_confirmation" class="block text-xs font-semibold text-stone-700 mb-1.5">Confirm Password</label>
 <div class="relative">
 <input id="password_confirmation" 
 :type="show ? 'text' : 'password'" 
 x-model="password_confirmation"
 required 
 class="w-full pl-3.5 pr-10 py-2 text-sm border border-stone-200 rounded-xl focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all placeholder-stone-400 bg-stone-50/50 text-stone-800 font-medium"
 placeholder="Re-enter your password"
 >
 <button type="button" @click="show = !show" class="absolute right-3 top-2.5 text-stone-400 hover:text-stone-600 p-1" title="Toggle password visibility">
 <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
 <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.024 10.024 0 014.162-5.386m3.074-1.272A10.025 10.025 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21m-2.105-2.105L12 12m0 0L3 3"/></svg>
 </button>
 </div>
 <p x-show="errors.password_confirmation" x-text="errors.password_confirmation ? errors.password_confirmation[0] : ''" class="text-xs text-rose-500 mt-1" style="display: none;"></p>
 </div>

 <!-- Terms & Conditions Checkbox -->
 <div class="flex items-center text-xs pt-1">
 <input id="terms" 
 type="checkbox" 
 required
 class="rounded border-stone-300 text-rose-500 focus:ring-rose-500/20 w-4 h-4 cursor-pointer"
 >
 <label for="terms" class="ml-2 text-stone-500 select-none cursor-pointer">I agree to the Terms & Conditions</label>
 </div>

 <!-- Submit Button -->
 <button type="submit" 
 :disabled="loading"
 class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors flex items-center justify-center gap-2 text-sm tracking-wide mt-2 shadow-md hover:shadow-lg"
 >
 <svg x-show="loading" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 <span x-text="loading ? 'Creating account...' : 'Create Account'"></span>
 </button>
 </form>

 @if(config('services.google.client_id') || config('services.facebook.client_id'))
 <div class="relative flex py-1 items-center">
 <div class="flex-grow border-t border-stone-200"></div>
 <span class="flex-shrink mx-3 text-stone-400 text-[10px] font-semibold uppercase tracking-wider">Or continue with</span>
 <div class="flex-grow border-t border-stone-200"></div>
 </div>

 <div class="grid grid-cols-2 gap-3">
 @if(config('services.google.client_id'))
 <a href="{{ route('oauth.redirect', 'google') }}" class="inline-flex items-center justify-center gap-2 px-3 py-2.5 border border-stone-200 rounded-xl font-semibold text-xs text-stone-700 bg-white hover:bg-stone-50 transition-colors shadow-sm select-none">
 <svg class="w-4 h-4" viewBox="0 0 24 24">
 <path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582l3.51-3.51C17.642 1.09 14.99 0 12 0 7.354 0 3.372 2.73 1.487 6.69l3.779 3.075z"/>
 <path fill="#34A853" d="M16.04 15.34a7.03 7.03 0 0 1-4.04 1.25c-3.118 0-5.787-2.023-6.732-4.83l-3.78 2.923C3.375 21.272 7.356 24 12 24c2.93 0 5.657-.982 7.697-2.673l-3.657-5.987z"/>
 <path fill="#4285F4" d="M23.49 12.27c0-.818-.073-1.609-.209-2.373H12v4.582h6.473c-.278 1.432-1.082 2.645-2.296 3.455l3.657 5.987C21.968 22.09 23.49 17.618 23.49 12.27z"/>
 <path fill="#FBBC05" d="M5.266 14.235a7.126 7.126 0 0 1-.357-2.235c0-.783.13-1.538.357-2.235L1.488 6.69A11.962 11.962 0 0 0 0 12c0 1.933.46 3.758 1.268 5.39l3.998-3.155z"/>
 </svg>
 <span>Google</span>
 </a>
 @endif
 @if(config('services.facebook.client_id'))
 <a href="{{ route('oauth.redirect', 'facebook') }}" class="inline-flex items-center justify-center gap-2 px-3 py-2.5 border border-stone-200 rounded-xl font-semibold text-xs text-stone-700 bg-white hover:bg-stone-50 transition-colors shadow-sm select-none">
 <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
 <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
 </svg>
 <span>Facebook</span>
 </a>
 @endif
 </div>
 @endif

 <!-- Login Redirect -->
 <div class="text-center pt-2 text-xs text-stone-500 border-t border-stone-100">
 Already have an account? 
 <a href="{{ route('login') }}" class="text-rose-500 hover:text-rose-600 font-bold ml-1 transition-colors hover:underline">Log In</a>
 </div>
 </div>
 </div>
</body>
</html>
