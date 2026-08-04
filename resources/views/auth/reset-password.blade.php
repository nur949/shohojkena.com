<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>Reset Password - {{ getSetting('site_name', 'ShohojKena') }}</title>

 <!-- Fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

 <!-- Scripts / Styles -->
 @vite(['resources/css/app.css', 'resources/js/app.js'])
 
 <style>
 body { font-family: 'Poppins', sans-serif; }
 </style>
</head>
<body class="min-h-screen bg-slate-50 flex flex-col justify-center items-center p-4 antialiased">
 
 <div class="w-full max-w-[400px] space-y-6">
 <!-- Back Link to Login -->
 <div class="flex justify-start pl-1">
 <a href="{{ route('login') }}" class="flex items-center gap-1.5 text-stone-500 hover:text-stone-900 transition-colors font-semibold text-xs uppercase tracking-wider">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
 <span>Back to Login</span>
 </a>
 </div>

 <!-- Form Card Container -->
 <div class="bg-white border border-stone-200 rounded-2xl shadow-sm p-6 sm:p-8 md:p-10 space-y-6">
 <!-- Logo & Title Section -->
 <div class="space-y-2">
 <div class="text-left">
 <span class="text-lg font-black text-stone-900 tracking-tight">
 SHOHOJ<span class="text-rose-500">KENA</span>
 </span>
 </div>

 <div class="pb-1">
 <h2 class="text-xl font-bold text-stone-800">Set New Password</h2>
 <p class="text-xs text-stone-500 mt-1">Please enter your email and set a new password for your account.</p>
 </div>
 </div>

 <!-- Form -->
 <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
 @csrf

 <!-- Password Reset Token -->
 <input type="hidden" name="token" value="{{ $request->route('token') }}">

 <!-- Email Address -->
 <div>
 <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">Email Address</label>
 <input id="email" 
 type="email" 
 name="email"
 value="{{ old('email', $request->email) }}"
 required 
 class="w-full px-3.5 py-2 text-sm border border-stone-200 rounded-xl focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all placeholder-stone-400 bg-transparent text-stone-800 font-medium"
 placeholder="Enter your email"
 >
 @error('email')
 <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
 @enderror
 </div>

 <!-- Password -->
 <div>
 <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">New Password</label>
 <input id="password" 
 type="password" 
 name="password"
 required 
 class="w-full px-3.5 py-2 text-sm border border-stone-200 rounded-xl focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all placeholder-stone-400 bg-transparent text-stone-800 font-medium"
 placeholder="Create new password"
 >
 @error('password')
 <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
 @enderror
 </div>

 <!-- Confirm Password -->
 <div>
 <label for="password_confirmation" class="block text-xs font-semibold text-stone-700 mb-1.5">Confirm Password</label>
 <input id="password_confirmation" 
 type="password" 
 name="password_confirmation"
 required 
 class="w-full px-3.5 py-2 text-sm border border-stone-200 rounded-xl focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all placeholder-stone-400 bg-transparent text-stone-800 font-medium"
 placeholder="Confirm new password"
 >
 @error('password_confirmation')
 <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
 @enderror
 </div>

 <!-- Submit Button -->
 <button type="submit" 
 class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors flex items-center justify-center gap-2 text-sm tracking-wide mt-2"
 >
 <span>Reset Password</span>
 </button>
 </form>
 </div>
 </div>
</body>
</html>
