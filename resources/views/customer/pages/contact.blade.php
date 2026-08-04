@extends('layouts.app')

@section('title', 'Contact Us — ' . getSetting('site_name', 'ShohojKena'))
@section('meta_description', getSetting('site_name', 'ShohojKena') . ' Contact us for any inquiries or support.')

@section('content')
<section class="py-12 md:py-20 bg-stone-50">
 <div class="container-app">
 <div class="text-center max-w-2xl mx-auto mb-16">
 <span class="text-rose-500 font-semibold text-sm uppercase tracking-widest block mb-3">Contact Us </span>
 <h1 class="text-4xl md:text-5xl font-extrabold font-display text-stone-900 tracking-tight mb-4">We'd Love to Hear From You</h1>
 <p class="text-stone-600">Contact us for any information regarding products, orders, or beauty inquiries. Our support team will answer your questions promptly.</p>
 </div>

 <div class="grid lg:grid-cols-3 gap-8">
 <!-- Contact Details Card -->
 <div class="lg:col-span-1 space-y-6">
 <div class="bg-white rounded-3xl p-8 shadow-sm border border-stone-150/50">
 <h2 class="text-xl font-bold font-display text-stone-850 mb-6">Contact Channels</h2>
 
 <div class="space-y-6">
 <!-- Phone -->
 <div class="flex items-start gap-4">
 <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
 </div>
 <div>
 <p class="text-xs text-stone-400 font-medium uppercase tracking-wider">Call Us </p>
 <a href="tel:{{ getSetting('site_phone') }}" class="text-sm font-semibold text-stone-850 hover:text-rose-500 transition-colors">{{ getSetting('site_phone', '+880 1700-000000') }}</a>
 </div>
 </div>

 <!-- Email -->
 <div class="flex items-start gap-4">
 <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
 </div>
 <div>
 <p class="text-xs text-stone-400 font-medium uppercase tracking-wider">Email </p>
 <a href="mailto:{{ getSetting('site_email') }}" class="text-sm font-semibold text-stone-850 hover:text-rose-500 transition-colors">{{ getSetting('site_email', 'support@shohojkena.com') }}</a>
 </div>
 </div>

 <!-- Address -->
 <div class="flex items-start gap-4">
 <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
 </div>
 <div>
 <p class="text-xs text-stone-400 font-medium uppercase tracking-wider">Office Address</p>
 <p class="text-sm font-semibold text-stone-850 leading-relaxed">{{ getSetting('site_address', 'Dhaka, Bangladesh') }}</p>
 </div>
 </div>
 </div>
 </div>

 <!-- Office Hours -->
 <div class="bg-stone-900 text-white rounded-3xl p-8 shadow-sm">
 <h3 class="text-lg font-bold font-display text-white mb-4">Customer Support Schedule</h3>
 <div class="space-y-3 text-sm text-stone-300">
 <div class="flex justify-between">
 <span>Saturday - Thursday</span>
 <span class="font-semibold text-white">9:00 AM - 8:00 PM</span>
 </div>
 <div class="flex justify-between">
 <span>Friday</span>
 <span class="font-semibold text-white">2:00 PM - 8:00 PM</span>
 </div>
 <div class="border-t border-stone-800 pt-3 mt-3">
 <p class="text-xs text-stone-400 italic">Orders can be placed online 24/7. Deliveries are processed daily.</p>
 </div>
 </div>
 </div>
 </div>

 <!-- Form Card -->
 <div class="lg:col-span-2">
 <div class="bg-white rounded-3xl p-8 md:p-10 shadow-sm border border-stone-150/50">
 <h2 class="text-2xl font-bold font-display text-stone-850 mb-6">Send Us a Message</h2>

 @if(session('success'))
 <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-medium mb-6">
 {{ session('success') }}
 </div>
 @endif

 <form action="{{ route('page.contact.store') }}" method="POST" class="space-y-6">
 @csrf
 <div class="grid md:grid-cols-2 gap-6">
 <div>
 <label for="name" class="label text-xs font-semibold text-stone-600 mb-1.5 block">Your Name</label>
 <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Enter your full name" 
 class="input rounded-xl border-stone-200 focus:border-rose-500 focus:ring-rose-500/20">
 @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
 </div>
 <div>
 <label for="email" class="label text-xs font-semibold text-stone-600 mb-1.5 block">Email Address</label>
 <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="Enter your email" 
 class="input rounded-xl border-stone-200 focus:border-rose-500 focus:ring-rose-500/20">
 @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
 </div>
 </div>

 <div>
 <label for="subject" class="label text-xs font-semibold text-stone-600 mb-1.5 block">Subject</label>
 <input type="text" name="subject" id="subject" required value="{{ old('subject') }}" placeholder="Enter message subject" 
 class="input rounded-xl border-stone-200 focus:border-rose-500 focus:ring-rose-500/20">
 @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
 </div>

 <div>
 <label for="message" class="label text-xs font-semibold text-stone-600 mb-1.5 block">Your Message</label>
 <textarea name="message" id="message" rows="5" required placeholder="Write your message in detail..." 
 class="textarea rounded-xl border-stone-200 focus:border-rose-500 focus:ring-rose-500/20 w-full p-3 border focus:outline-none"></textarea>
 @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
 </div>

 <button type="submit" class="btn btn-primary btn-lg w-full md:w-auto px-8 rounded-xl">Submit Message</button>
 </form>
 </div>
 </div>
 </div>
 </div>
</section>
@endsection
