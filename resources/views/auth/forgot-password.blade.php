<!DOCTYPE html>
<html lang="en" class="h-full overflow-y-scroll">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>Forgot Password - {{ getSetting('site_name', 'ShohojKena') }}</title>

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
 <!-- Back Link to Login -->
 <div class="flex justify-start pl-1">
 <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-stone-800 bg-white/90 hover:bg-white backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/60 shadow-sm transition-all font-semibold text-xs uppercase tracking-wider">
 <svg class="w-4 h-4 text-stone-700" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
 <span>Back to Login</span>
 </a>
 </div>

 <!-- Form Card Container -->
 <div class="bg-white/95 backdrop-blur-md border border-white/60 rounded-3xl shadow-2xl p-6 sm:p-8 md:p-10 space-y-6"
 x-data="{
 email: '',
 errors: {},
 loading: false,
 successMessage: '',
 errorMessage: '',
 async submitForm() {
 this.loading = true;
 this.errors = {};
 this.successMessage = '';
 this.errorMessage = '';
 
 try {
 const response = await fetch('{{ route('password.email') }}', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
 'Accept': 'application/json'
 },
 body: JSON.stringify({
 email: this.email
 })
 });
 
 const data = await response.json();
 
 if (response.ok) {
 this.successMessage = data.status || 'We have sent your password reset link!';
 this.email = '';
 } else if (response.status === 422) {
 this.errors = data.errors;
 } else {
 this.errorMessage = data.message || 'Something went wrong. Please try again.';
 }
 } catch (error) {
 this.errorMessage = 'An error occurred. Please try again.';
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
 <h2 class="text-xl font-bold text-stone-800">Reset Password</h2>
 <p class="text-xs text-stone-500 mt-1">Enter your email address and we'll email you a password reset link.</p>
 </div>
 </div>

 <!-- Success Banner -->
 <div x-show="successMessage" x-transition
 class="p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-xs font-medium text-emerald-700 flex items-start gap-2 shadow-sm"
 style="display: none;"
 >
 <svg class="w-4 h-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 <span x-text="successMessage"></span>
 </div>

 <!-- Error Banner -->
 <div x-show="errorMessage" x-transition
 class="p-3 rounded-xl bg-rose-50 border border-rose-100 text-xs font-medium text-rose-600 flex items-start gap-2 shadow-sm"
 style="display: none;"
 >
 <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
 <span x-text="errorMessage"></span>
 </div>

 <!-- Form -->
 <form @submit.prevent="submitForm()" class="space-y-4">
 @csrf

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

 <!-- Submit Button -->
 <button type="submit" 
 :disabled="loading"
 class="w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors flex items-center justify-center gap-2 text-sm tracking-wide mt-2 shadow-md hover:shadow-lg"
 >
 <svg x-show="loading" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 <span x-text="loading ? 'Sending link...' : 'Email Reset Link'"></span>
 </button>
 </form>
 </div>
 </div>
</body>
</html>
