@extends('layouts.app')

@section('title', 'Privacy Policy — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<section class="py-12 md:py-20 bg-stone-50">
 <div class="container-app max-w-4xl">
 <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-stone-150/50">
 <span class="text-rose-500 font-semibold text-sm uppercase tracking-widest block mb-3">Legal Information</span>
 <h1 class="text-3xl md:text-4xl font-bold font-display text-stone-900 mb-2">Privacy Policy</h1>
 <p class="text-xs text-stone-400 mb-8 font-medium">Last updated: June 2026</p>

 <div class="prose prose-stone max-w-none space-y-6 text-stone-600 leading-relaxed text-sm">
 <p>
 {{ getSetting('site_name', 'ShohojKena') }} - Protecting the privacy of our visitors and customers is our top priority. This Privacy Policy document outlines the types of information we collect and how it is used.
 </p>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">1. Information We Collect</h2>
 <p>
 We collect personal information that you directly provide when placing an order, creating an account, subscribing to our newsletter, or contacting customer support. This may include:
 </p>
 <ul class="list-disc pl-5 space-y-2">
 <li>Contact information such as Name, Email Address, Delivery Address, and Phone Number.</li>
 <li>Payment information (safely processed via external gateways; we do not store full card information on our servers).</li>
 <li>Order history and product preferences.</li>
 </ul>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">2. How We Use Your Information</h2>
 <p>
 The information collected is used in various ways to improve your shopping experience, including:
 </p>
 <ul class="list-disc pl-5 space-y-2">
 <li>Operating the website and successfully delivering ordered products.</li>
 <li>Improving our product catalog and website features.</li>
 <li>Analyzing customer preferences and usage patterns.</li>
 <li>Communicating regarding customer support, shipping updates, and promotional offers.</li>
 <li>Preventing fraud and enhancing security.</li>
 </ul>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">3. Log Files & Cookies</h2>
 <p>
 {{ getSetting('site_name', 'ShohojKena') }} uses standard log files and cookie technology. Cookies are used to store browser information and user preferences to deliver an improved and personalized experience.
 </p>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">4. Third-Party Services</h2>
 <p>
 For order processing and package delivery, necessary information may be shared with trusted third-party partners (such as courier services and payment processors). All third-party partners are committed to respecting your privacy.
 </p>

 <h2 class="text-lg font-bold font-display text-stone-850 pt-4 border-t border-stone-100">5. Your Consent</h2>
 <p>
 By using our website, you accept our Privacy Policy and agree to all its Terms & Conditions. If you have any questions about this policy, feel free to contact us.
 </p>
 </div>
 </div>
 </div>
</section>
@endsection
