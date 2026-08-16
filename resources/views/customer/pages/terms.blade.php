@extends('layouts.app')

@section('title', 'Terms & Conditions — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<section class="py-12 md:py-20 bg-stone-50">
 <div class="container-app max-w-4xl">
 <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-stone-150/50">
 <span class="text-rose-500 font-semibold text-sm uppercase tracking-widest block mb-3">Legal Information</span>
 <h1 class="text-3xl md:text-4xl font-bold font-display text-stone-900 mb-2">Terms & Conditions of Use</h1>
 <p class="text-xs text-stone-400 mb-8 font-medium">Last updated: June 2026</p>

 <div class="prose prose-stone max-w-none space-y-6 text-stone-600 leading-relaxed text-sm">
 <p>
 {{ getSetting('site_name', 'ShohojKena') }} - Welcome! These Terms & Conditions of use {{ getSetting('site_name', 'ShohojKena') }} website ({{ url('/') }}) govern your use of the website.
 </p>
 <p>
 By using our website, you agree to comply fully with these Terms & Conditions. If you do not agree with any part of these terms, please refrain from using the website.
 </p>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">1. Intellectual Property</h2>
 <p>
 Unless otherwise stated, {{ getSetting('site_name', 'ShohojKena') }} and/or its licensors own the intellectual property rights for all material on this website.
 </p>
 <p>You must not:</p>
 <ul class="list-disc pl-5 space-y-2">
 <li>{{ getSetting('site_name', 'ShohojKena') }} republish material from this website.</li>
 <li>{{ getSetting('site_name', 'ShohojKena') }} sell, rent, or sub-license material from this website.</li>
 <li>{{ getSetting('site_name', 'ShohojKena') }} reproduce, duplicate, or copy material from this website.</li>
 <li>redistribute content from this website for commercial purposes.</li>
 </ul>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">2. Products & Pricing</h2>
 <p>
 All products, details, and prices shown on the website are subject to change without prior notice. We reserve the right to modify or discontinue any product at any time.
 </p>
 <p>
 We make every effort to display product colors and images accurately. However, slight variations may occur due to display differences on your device.
 </p>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">3. Orders & Billing</h2>
 <p>
 We reserve the right to accept or cancel any order. If an order is modified or canceled, we will notify you via the provided email or phone number.
 </p>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">4. Shipping & Return Policy</h2>
 <p>
 Shipping charges and estimated delivery times are detailed during checkout (Inside Dhaka Tk 60, Outside Dhaka Tk 120, and Free delivery on orders above Tk 3000). Our 7-day Easy Returns policy applies to all eligible products. For comprehensive guidelines on replacements, timelines, and payment payouts, please read our full <a href="{{ route('page.return-refund-policy') }}" class="text-rose-600 font-semibold hover:underline">Return & Refund Policy</a>.
 </p>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">5. Limitation of Liability</h2>
 <p>
 In no event shall {{ getSetting('site_name', 'ShohojKena') }} or its officers be held liable for any damages arising out of your use of this website.
 </p>
 </div>
 </div>
 </div>
</section>
@endsection
