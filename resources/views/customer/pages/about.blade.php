@extends('layouts.app')

@section('title', 'About Us — ' . getSetting('site_name', 'ShohojKena'))
@section('meta_description', getSetting('site_name', 'ShohojKena') . ' is committed to delivering 100% original, premium cosmetics and beauty products directly to your doorstep.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-rose-50 to-stone-50 py-16 md:py-24 overflow-hidden">
 <div class="container-app relative z-10 text-center">
 <span class="text-rose-500 font-semibold text-sm uppercase tracking-widest block mb-3">Our Story</span>
 <h1 class="text-4xl md:text-6xl font-extrabold font-display text-stone-900 tracking-tight mb-6">
 Elegant. Original. <br class="hidden md:inline"><span class="text-gradient">Pure Beauty.</span>
 </h1>
 <p class="text-lg text-stone-600 max-w-2xl mx-auto leading-relaxed">
 {{ getSetting('site_name', 'ShohojKena') }} - Welcome! We are dedicated to bringing the world's finest beauty products to your hands. We believe self-care is an art, and everyone deserves the best in their daily routine.
 </p>
 </div>
 <!-- Subtle absolute design elements -->
 <div class="absolute top-1/2 left-0 -translate-y-1/2 w-64 h-64 bg-rose-200/20 rounded-full blur-3xl"></div>
 <div class="absolute bottom-0 right-0 w-96 h-96 bg-pink-200/20 rounded-full blur-3xl"></div>
</section>

<!-- Brand Values -->
<section class="py-16 bg-white border-t border-b border-stone-100">
 <div class="container-app">
 <div class="grid md:grid-cols-2 gap-12 items-center">
 <div>
 <h2 class="text-3xl font-bold font-display text-stone-900 mb-6">{{ getSetting('site_name', 'ShohojKena') }} Values & Commitment</h2>
 <div class="space-y-6">
 <p class="text-stone-600 leading-relaxed">
 {{ getSetting('site_name', 'ShohojKena') }} was founded to eliminate doubts regarding counterfeit products. We deeply understand the importance of using authentic products for your skin.
 </p>
 <p class="text-stone-600 leading-relaxed">
 Every item in our store is sourced directly from official, certified distributors after quality verification. We are committed to transparency, quality, and an excellent customer experience.
 </p>
 </div>
 </div>
 <div class="grid grid-cols-2 gap-6">
 <!-- Card 1 -->
 <div class="p-6 rounded-2xl bg-stone-50 border border-stone-100 hover:border-rose-150 transition-all duration-300">
 <div class="w-10 h-10 rounded-lg bg-rose-100/70 text-rose-500 flex items-center justify-center mb-4">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
 </div>
 <h3 class="font-bold text-stone-800 mb-1">100% Original</h3>
 <p class="text-xs text-stone-500">Sourced directly from brands & 100% verified original products.</p>
 </div>
 <!-- Card 2 -->
 <div class="p-6 rounded-2xl bg-stone-50 border border-stone-100 hover:border-rose-150 transition-all duration-300">
 <div class="w-10 h-10 rounded-lg bg-rose-100/70 text-rose-500 flex items-center justify-center mb-4">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
 </div>
 <h3 class="font-bold text-stone-800 mb-1">Fast Delivery</h3>
 <p class="text-xs text-stone-500">Carefully packaged and delivered in the fastest time.</p>
 </div>
 <!-- Card 3 -->
 <div class="p-6 rounded-2xl bg-stone-50 border border-stone-100 hover:border-rose-150 transition-all duration-300">
 <div class="w-10 h-10 rounded-lg bg-rose-100/70 text-rose-500 flex items-center justify-center mb-4">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
 </div>
 <h3 class="font-bold text-stone-800 mb-1">Best Quality Guarantee</h3>
 <p class="text-xs text-stone-500">Safe for skin and dermatologically approved best products.</p>
 </div>
 <!-- Card 4 -->
 <div class="p-6 rounded-2xl bg-stone-50 border border-stone-100 hover:border-rose-150 transition-all duration-300">
 <div class="w-10 h-10 rounded-lg bg-rose-100/70 text-rose-500 flex items-center justify-center mb-4">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
 </div>
 <h3 class="font-bold text-stone-800 mb-1">24/7 Support</h3>
 <p class="text-xs text-stone-500">Always available sincere customer support for all your needs.</p>
 </div>
 </div>
 </div>
 </div>
</section>

<!-- Stats Showcase -->
<section class="py-16 bg-stone-50">
 <div class="container-app">
 <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
 <div>
 <p class="text-4xl md:text-5xl font-extrabold font-display text-rose-500 mb-2">10,000+</p>
 <p class="text-sm font-semibold text-stone-600">Satisfied Customers</p>
 </div>
 <div>
 <p class="text-4xl md:text-5xl font-extrabold font-display text-rose-500 mb-2">50+</p>
 <p class="text-sm font-semibold text-stone-600">Global Brands</p>
 </div>
 <div>
 <p class="text-4xl md:text-5xl font-extrabold font-display text-rose-500 mb-2">100%</p>
 <p class="text-sm font-semibold text-stone-600">Original Products Guarantee</p>
 </div>
 <div>
 <p class="text-4xl md:text-5xl font-extrabold font-display text-rose-500 mb-2">24 Hours</p>
 <p class="text-sm font-semibold text-stone-600">Average Shipping Time</p>
 </div>
 </div>
 </div>
</section>
@endsection
