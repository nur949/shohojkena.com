@extends('layouts.app')

@section('title', 'Return & Refund Policy — 7-Day Easy Return & Instant Refund | ' . getSetting('site_name', 'ShohojKena'))
@section('meta_description', 'Read our clear 7-day return and refund policy at ' . getSetting('site_name', 'ShohojKena') . '. Enjoy easy replacements, doorstep courier pickup, and fast bKash/Nagad/Bank refund guarantee.')
@section('canonical', route('page.return-refund-policy'))

@php
    $siteName = getSetting('site_name', 'ShohojKena');
    $sitePhone = getSetting('site_phone', '+880 1739-391331');
    $siteEmail = getSetting('site_email', 'support@shohojkena.com');
    $rawWa = getSetting('whatsapp_number', '8801739391331');
    $waNum = preg_replace('/[^0-9]/', '', $rawWa ?: '8801739391331');
    $pageUrl = route('page.return-refund-policy');
@endphp

@push('head')
@php
$breadcrumbJson = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => route('home'),
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => 'Return & Refund Policy',
            'item' => $pageUrl,
        ],
    ]
];

$merchantReturnPolicyJson = [
    '@context' => 'https://schema.org',
    '@type' => 'MerchantReturnPolicy',
    '@id' => $pageUrl . '#return-policy',
    'applicableCountry' => 'BD',
    'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
    'merchantReturnDays' => 7,
    'returnMethod' => 'https://schema.org/ReturnByMail',
    'returnFees' => 'https://schema.org/FreeReturn',
    'refundType' => 'https://schema.org/FullRefund',
    'itemCondition' => 'https://schema.org/NewCondition',
    'url' => $pageUrl,
    'description' => '7-day easy return and refund policy for all products on ' . $siteName . '. Free replacement or full refund for defective, damaged, or incorrect items.',
    'merchantReturnLink' => $pageUrl
];

$faqJson = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'How many days do I have to return or exchange a product?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'You can request a return or replacement within 7 calendar days from the date your package was delivered.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'What products are eligible for returns and refunds?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Products that arrive damaged, defective, leaking, expired, or incorrect are 100% eligible for free replacement or full refund. Unopened beauty products with factory seal intact can also be returned within 7 days.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'How do I receive my refund if I paid with Cash on Delivery (COD)?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'For Cash on Delivery orders, we process your refund directly to your personal bKash, Nagad, Rocket, or Bank account within 24 to 48 hours of inspecting the returned parcel.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Is there any return shipping fee for damaged or incorrect items?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'No, absolutely not. If the issue is due to damage during transit, a manufacturing defect, or a wrong item sent by us, ShohojKena bears 100% of all return shipping and pickup costs.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Can opened skincare or makeup cosmetics be returned?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Due to health and personal hygiene safety standards, opened or used cosmetics and skincare products cannot be returned unless an authentic defect or transit damage is verified upon initial unboxing.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'How do I start a return or exchange request?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Simply message our WhatsApp support or call our customer service hotline with your Order Number and a short video/photo of the received parcel. Our team will initiate doorstep pickup.'
            ]
        ]
    ]
];
@endphp

<script type="application/ld+json">
{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($merchantReturnPolicyJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($faqJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<!-- Breadcrumbs Navigation -->
<nav aria-label="Breadcrumb" class="bg-stone-100/80 border-b border-stone-200/80">
    <div class="container-app py-3.5">
        <ol class="flex items-center gap-2 text-xs md:text-sm text-stone-600">
            <li class="flex items-center gap-1.5">
                <a href="{{ route('home') }}" class="hover:text-rose-600 transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Home</span>
                </a>
            </li>
            <li class="text-stone-300">/</li>
            <li>
                <span class="text-stone-900 font-semibold" aria-current="page">Return & Refund Policy</span>
            </li>
        </ol>
    </div>
</nav>

<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-rose-50/60 via-stone-50 to-white py-12 md:py-16 border-b border-stone-200/70 overflow-hidden">
    <div class="container-app relative z-10 max-w-4xl text-center px-4">
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold uppercase tracking-wider mb-4 border border-rose-200/80 shadow-2xs">
            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Customer Protection & Satisfaction
        </span>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-black font-display text-stone-900 tracking-tight mb-4">
            Return & Refund Policy
        </h1>
        <p class="text-sm sm:text-base md:text-lg text-stone-600 max-w-2xl mx-auto leading-relaxed mb-6">
            At <strong>{{ $siteName }}</strong>, your satisfaction is our foremost priority. We offer a transparent, hassle-free <strong>7-day return policy</strong> and instant refund guarantee across Bangladesh.
        </p>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/90 border border-stone-200 text-xs font-medium text-stone-500 shadow-2xs">
            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Policy updated: <strong>August 2026</strong> • Fully compliant with Bangladesh Consumer Protection Regulations</span>
        </div>
    </div>
    <!-- Decorative Blurs -->
    <div class="absolute top-0 left-1/4 w-72 h-72 bg-rose-200/25 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-pink-200/20 rounded-full blur-3xl pointer-events-none"></div>
</section>

<!-- Trust Highlights Grid -->
<section class="py-8 sm:py-12 bg-white border-b border-stone-200/70">
    <div class="container-app max-w-6xl">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-6">
            
            <!-- Highlight 1 -->
            <div class="p-4 sm:p-6 rounded-2xl bg-stone-50 border border-stone-200/80 hover:border-rose-300 hover:shadow-xs transition-all flex flex-col items-center text-center">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mb-3 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <h3 class="font-extrabold font-display text-sm sm:text-base text-stone-900 mb-1">7 Days Easy Return</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Request return or exchange within 7 days of parcel delivery.</p>
            </div>

            <!-- Highlight 2 -->
            <div class="p-4 sm:p-6 rounded-2xl bg-stone-50 border border-stone-200/80 hover:border-rose-300 hover:shadow-xs transition-all flex flex-col items-center text-center">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-3 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-extrabold font-display text-sm sm:text-base text-stone-900 mb-1">100% Money Back</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Fast full refunds to bKash, Nagad, Rocket, or Bank account.</p>
            </div>

            <!-- Highlight 3 -->
            <div class="p-4 sm:p-6 rounded-2xl bg-stone-50 border border-stone-200/80 hover:border-rose-300 hover:shadow-xs transition-all flex flex-col items-center text-center">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mb-3 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h3 class="font-extrabold font-display text-sm sm:text-base text-stone-900 mb-1">Free Replacement</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Zero courier fee replacement for damaged or wrong products.</p>
            </div>

            <!-- Highlight 4 -->
            <div class="p-4 sm:p-6 rounded-2xl bg-stone-50 border border-stone-200/80 hover:border-rose-300 hover:shadow-xs transition-all flex flex-col items-center text-center">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-3 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="font-extrabold font-display text-sm sm:text-base text-stone-900 mb-1">24-48h Processing</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Fast verification and express refund payout processing.</p>
            </div>

        </div>
    </div>
</section>

<!-- Step-by-Step Return Process Workflow -->
<section class="py-12 md:py-16 bg-stone-50">
    <div class="container-app max-w-5xl">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-rose-600 font-bold text-xs uppercase tracking-wider block mb-1">How It Works</span>
            <h2 class="text-2xl sm:text-3xl font-bold font-display text-stone-900 mb-2">4 Simple Steps to Return or Exchange</h2>
            <p class="text-xs sm:text-sm text-stone-600">Returning a product on {{ $siteName }} is smooth and painless. Here is our straightforward 4-step workflow.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 relative">
            
            <!-- Step 1 -->
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-2xs hover:shadow-xs transition-all relative">
                <span class="absolute top-4 right-4 w-7 h-7 rounded-full bg-rose-50 text-rose-600 font-extrabold text-xs flex items-center justify-center border border-rose-200">1</span>
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-stone-900 mb-1.5">1. Contact Support</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Reach out on WhatsApp or call our helpline within 7 days of receiving your package.</p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-2xs hover:shadow-xs transition-all relative">
                <span class="absolute top-4 right-4 w-7 h-7 rounded-full bg-rose-50 text-rose-600 font-extrabold text-xs flex items-center justify-center border border-rose-200">2</span>
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-stone-900 mb-1.5">2. Share Proof</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Share your Order Number and quick photos/video of the item & invoice box.</p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-2xs hover:shadow-xs transition-all relative">
                <span class="absolute top-4 right-4 w-7 h-7 rounded-full bg-rose-50 text-rose-600 font-extrabold text-xs flex items-center justify-center border border-rose-200">3</span>
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-stone-900 mb-1.5">3. Doorstep Pickup</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Our courier rider collects the package from your doorstep or nearest hub.</p>
            </div>

            <!-- Step 4 -->
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-2xs hover:shadow-xs transition-all relative">
                <span class="absolute top-4 right-4 w-7 h-7 rounded-full bg-rose-50 text-rose-600 font-extrabold text-xs flex items-center justify-center border border-rose-200">4</span>
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-stone-900 mb-1.5">4. Refund / Swap</h3>
                <p class="text-xs text-stone-500 leading-relaxed">Receive instant refund to bKash/Nagad or new replacement package in 24-48h.</p>
            </div>

        </div>
    </div>
</section>

<!-- Eligible vs Non-Returnable Conditions -->
<section class="py-12 md:py-16 bg-white border-t border-b border-stone-200/70">
    <div class="container-app max-w-5xl">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-rose-600 font-bold text-xs uppercase tracking-wider block mb-1">Return Criteria</span>
            <h2 class="text-2xl sm:text-3xl font-bold font-display text-stone-900 mb-2">Eligibility & Conditions</h2>
            <p class="text-xs sm:text-sm text-stone-600">To maintain 100% product authenticity and safety for all customers, please review our return criteria:</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            
            <!-- Eligible Box -->
            <div class="p-6 sm:p-8 rounded-3xl bg-emerald-50/50 border-2 border-emerald-200/80 shadow-2xs">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold font-display text-emerald-950">Eligible for 100% Free Return</h3>
                        <p class="text-xs text-emerald-700">Full replacement or immediate money-back refund</p>
                    </div>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm text-stone-700">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span><strong>Damaged in Transit:</strong> Product bottle broken, leaking, or crushed packaging on delivery.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span><strong>Incorrect Product:</strong> Wrong item, different shade, or incorrect volume sent by mistake.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span><strong>Manufacturing Defect:</strong> Defective pump dispenser, missing applicator, or altered consistency.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span><strong>Expired Product:</strong> Product near or past expiration date upon receipt.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span><strong>Unopened & Sealed:</strong> Original brand shrink wrap, intact security stickers, and unused condition.</span>
                    </li>
                </ul>
            </div>

            <!-- Non-Returnable Box -->
            <div class="p-6 sm:p-8 rounded-3xl bg-rose-50/40 border-2 border-rose-200/80 shadow-2xs">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold font-display text-rose-950">Non-Returnable Conditions</h3>
                        <p class="text-xs text-rose-700">Health, hygiene & safety regulations</p>
                    </div>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm text-stone-700">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        <span><strong>Opened / Swatched Cosmetics:</strong> Unsealed skincare, lipsticks, foundations, or perfumes after testing.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        <span><strong>Beyond 7 Days:</strong> Return or exchange requests initiated after the 7-calendar-day window.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        <span><strong>Customer Mishandling:</strong> Physical damage, dropping, or incorrect storage after receipt.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        <span><strong>Missing Components:</strong> Items returned without original outer packaging, caps, or complimentary gifts.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        <span><strong>Clearance Flash Sales:</strong> Items explicitly marked as "Final Sale / Non-Returnable" at checkout.</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- Comprehensive Policy Details -->
<section class="py-12 md:py-16 bg-stone-50">
    <div class="container-app max-w-4xl space-y-8">
        
        <!-- Section 1 -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 md:p-10 border border-stone-200/80 shadow-2xs">
            <h2 class="text-xl sm:text-2xl font-bold font-display text-stone-900 mb-4 pb-3 border-b border-stone-100 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm font-extrabold shrink-0">1</span>
                <span>Return Window & Timeline</span>
            </h2>
            <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed space-y-3">
                <p>
                    You have exactly <strong>7 calendar days</strong> from the date of physical parcel delivery to request a return, refund, or exchange. The delivery timestamp recorded by our courier partner (Steadfast / RedX / Pathao / Paperfly) will serve as the official delivery date.
                </p>
                <p>
                    We encourage all customers to inspect the outer packaging and verify items immediately upon receiving them from the delivery rider. If you spot any damage or leakage, please take an unboxing photo or video right away.
                </p>
            </div>
        </div>

        <!-- Section 2 -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 md:p-10 border border-stone-200/80 shadow-2xs">
            <h2 class="text-xl sm:text-2xl font-bold font-display text-stone-900 mb-4 pb-3 border-b border-stone-100 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm font-extrabold shrink-0">2</span>
                <span>Zero-Risk Guarantee for Damaged or Wrong Items</span>
            </h2>
            <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed space-y-3">
                <p>
                    If you receive an item that is damaged during courier transit, defective, or incorrect compared to your order confirmation:
                </p>
                <div class="grid sm:grid-cols-2 gap-3 my-3">
                    <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 text-emerald-900">
                        <p class="font-bold text-xs sm:text-sm mb-1">✅ 100% Free Doorstep Replacement</p>
                        <p class="text-[11px] sm:text-xs text-emerald-700">We send a fresh authentic unit immediately at zero extra cost.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-rose-50/70 border border-rose-200 text-rose-900">
                        <p class="font-bold text-xs sm:text-sm mb-1">💰 Full Money-Back Refund</p>
                        <p class="text-[11px] sm:text-xs text-rose-700">Receive 100% of product price + delivery fee refunded to your bKash/Nagad.</p>
                    </div>
                </div>
                <p>
                    {{ $siteName }} takes full financial and operational responsibility for any mistake on our end. You will never be charged for return shipping in these instances.
                </p>
            </div>
        </div>

        <!-- Section 3 -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 md:p-10 border border-stone-200/80 shadow-2xs">
            <h2 class="text-xl sm:text-2xl font-bold font-display text-stone-900 mb-4 pb-3 border-b border-stone-100 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm font-extrabold shrink-0">3</span>
                <span>Refund Methods, Channels & Payout Time</span>
            </h2>
            <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed space-y-4">
                <p>
                    Once the returned item is received at our hub and passes basic quality verification (typically within 24 hours of arrival), your refund is immediately initiated according to your original payment method:
                </p>
                
                <!-- Table for Refund Methods -->
                <div class="overflow-x-auto rounded-2xl border border-stone-200">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-stone-100/90 text-stone-900 font-bold border-b border-stone-200">
                            <tr>
                                <th class="p-3 sm:p-4">Payment Method</th>
                                <th class="p-3 sm:p-4">Refund Channel</th>
                                <th class="p-3 sm:p-4">Processing Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/80 text-stone-700">
                            <tr class="hover:bg-stone-50/50">
                                <td class="p-3 sm:p-4 font-semibold">Cash on Delivery (COD)</td>
                                <td class="p-3 sm:p-4">bKash / Nagad / Rocket / Bank Transfer</td>
                                <td class="p-3 sm:p-4 text-emerald-600 font-bold">24 – 48 Hours</td>
                            </tr>
                            <tr class="hover:bg-stone-50/50">
                                <td class="p-3 sm:p-4 font-semibold">bKash / Nagad Online</td>
                                <td class="p-3 sm:p-4">Original MFS Wallet Account</td>
                                <td class="p-3 sm:p-4 text-emerald-600 font-bold">24 – 48 Hours</td>
                            </tr>
                            <tr class="hover:bg-stone-50/50">
                                <td class="p-3 sm:p-4 font-semibold">Credit / Debit Card</td>
                                <td class="p-3 sm:p-4">Original Card Issuer Account</td>
                                <td class="p-3 sm:p-4 font-semibold text-stone-800">3 – 5 Business Days</td>
                            </tr>
                            <tr class="hover:bg-stone-50/50">
                                <td class="p-3 sm:p-4 font-semibold">Store Credit Voucher</td>
                                <td class="p-3 sm:p-4">{{ $siteName }} Digital Gift Voucher (+5% bonus)</td>
                                <td class="p-3 sm:p-4 text-rose-600 font-bold">Instant (within 1 Hour)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="text-[11px] sm:text-xs text-stone-500 italic">
                    * Note: Banking processing times may occasionally vary slightly based on individual commercial bank clearance policies and public holidays.
                </p>
            </div>
        </div>

        <!-- Section 4 -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 md:p-10 border border-stone-200/80 shadow-2xs">
            <h2 class="text-xl sm:text-2xl font-bold font-display text-stone-900 mb-4 pb-3 border-b border-stone-100 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm font-extrabold shrink-0">4</span>
                <span>Return Shipping & Doorstep Courier Pickup</span>
            </h2>
            <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed space-y-3">
                <ul class="space-y-2 list-disc pl-5">
                    <li>
                        <strong>Inside Dhaka City:</strong> Our reverse logistics partner will arrange a doorstep pickup directly from your shipping address within <strong>24 to 48 hours</strong> of approval.
                    </li>
                    <li>
                        <strong>Outside Dhaka (All 64 Districts):</strong> You can hand over the package to our designated courier rider during doorstep pickup, or drop it off at your nearest Steadfast / RedX / Pathao / Sundarban courier branch using our return parcel tracking code.
                    </li>
                    <li>
                        <strong>Package Safety:</strong> Please ensure the product is packed securely in the original box with sufficient cushioning (bubble wrap or newspaper) to prevent transit damages on its return journey.
                    </li>
                </ul>
            </div>
        </div>

        <!-- Section 5 -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 md:p-10 border border-stone-200/80 shadow-2xs">
            <h2 class="text-xl sm:text-2xl font-bold font-display text-stone-900 mb-4 pb-3 border-b border-stone-100 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm font-extrabold shrink-0">5</span>
                <span>Order Cancellation Policy</span>
            </h2>
            <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed space-y-3">
                <p>
                    <strong>Cancellation Before Dispatch:</strong> You can cancel your order at any time completely free of charge before it has been dispatched from our warehouse. Just contact customer support via WhatsApp or phone.
                </p>
                <p>
                    <strong>Cancellation After Dispatch:</strong> Once your parcel has been handed over to the courier service and is out for delivery, cancellation is not possible in transit. You may reject the parcel upon arrival or initiate a return according to our return policy guidelines.
                </p>
            </div>
        </div>

        <!-- Section 6 -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 md:p-10 border border-stone-200/80 shadow-2xs">
            <h2 class="text-xl sm:text-2xl font-bold font-display text-stone-900 mb-4 pb-3 border-b border-stone-100 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm font-extrabold shrink-0">6</span>
                <span>Exchanges (Change of Shade or Product)</span>
            </h2>
            <div class="prose max-w-none text-stone-600 text-xs sm:text-sm leading-relaxed space-y-3">
                <p>
                    Purchased the wrong lipstick shade, foundation undertone, or skincare formula by mistake? If the product remains completely <strong>unopened, sealed, and unused</strong>, you are eligible for an exchange within 7 days.
                </p>
                <p>
                    For change-of-mind exchanges where {{ $siteName }} sent the correct item as ordered, standard return and redelivery shipping charges (Inside Dhaka ৳60, Outside Dhaka ৳120) will apply.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- Interactive FAQ Section with Alpine.js -->
<section class="py-12 md:py-16 bg-white border-t border-stone-200/70" x-data="{ activeFaq: null }">
    <div class="container-app max-w-4xl">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-rose-600 font-bold text-xs uppercase tracking-wider block mb-1">Frequently Asked Questions</span>
            <h2 class="text-2xl sm:text-3xl font-bold font-display text-stone-900 mb-2">Return & Refund FAQs</h2>
            <p class="text-xs sm:text-sm text-stone-600">Quick answers to common questions about our returns and refund policy.</p>
        </div>

        <div class="space-y-3.5">
            
            <!-- FAQ 1 -->
            <div class="rounded-2xl border border-stone-200/90 overflow-hidden bg-stone-50/60 transition-all" :class="activeFaq === 1 ? 'border-rose-300 bg-rose-50/20 shadow-2xs' : 'hover:border-stone-300'">
                <button type="button" @click="activeFaq = activeFaq === 1 ? null : 1" class="w-full p-4 sm:p-5 text-left font-bold text-sm sm:text-base text-stone-900 flex items-center justify-between gap-4 cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 text-xs font-bold flex items-center justify-center shrink-0">Q1</span>
                        <span>How many days do I have to return or exchange a product?</span>
                    </span>
                    <svg class="w-5 h-5 text-stone-400 shrink-0 transition-transform duration-200" :class="activeFaq === 1 ? 'rotate-180 text-rose-600' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="activeFaq === 1" x-collapse x-cloak class="px-4 sm:px-5 pb-5 pt-1 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-200/50">
                    You have a full <strong>7 calendar days</strong> starting from the day your parcel is delivered to notify us and request a return, refund, or exchange.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="rounded-2xl border border-stone-200/90 overflow-hidden bg-stone-50/60 transition-all" :class="activeFaq === 2 ? 'border-rose-300 bg-rose-50/20 shadow-2xs' : 'hover:border-stone-300'">
                <button type="button" @click="activeFaq = activeFaq === 2 ? null : 2" class="w-full p-4 sm:p-5 text-left font-bold text-sm sm:text-base text-stone-900 flex items-center justify-between gap-4 cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 text-xs font-bold flex items-center justify-center shrink-0">Q2</span>
                        <span>What products are eligible for returns and refunds?</span>
                    </span>
                    <svg class="w-5 h-5 text-stone-400 shrink-0 transition-transform duration-200" :class="activeFaq === 2 ? 'rotate-180 text-rose-600' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="activeFaq === 2" x-collapse x-cloak class="px-4 sm:px-5 pb-5 pt-1 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-200/50">
                    Products that arrive damaged during transit, defective, expired, leaking, or mismatched with your order are 100% eligible for immediate replacement or full refund. Unopened beauty products with factory seal intact can also be returned.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="rounded-2xl border border-stone-200/90 overflow-hidden bg-stone-50/60 transition-all" :class="activeFaq === 3 ? 'border-rose-300 bg-rose-50/20 shadow-2xs' : 'hover:border-stone-300'">
                <button type="button" @click="activeFaq = activeFaq === 3 ? null : 3" class="w-full p-4 sm:p-5 text-left font-bold text-sm sm:text-base text-stone-900 flex items-center justify-between gap-4 cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 text-xs font-bold flex items-center justify-center shrink-0">Q3</span>
                        <span>How do I receive my refund if I paid with Cash on Delivery (COD)?</span>
                    </span>
                    <svg class="w-5 h-5 text-stone-400 shrink-0 transition-transform duration-200" :class="activeFaq === 3 ? 'rotate-180 text-rose-600' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="activeFaq === 3" x-collapse x-cloak class="px-4 sm:px-5 pb-5 pt-1 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-200/50">
                    For Cash on Delivery orders, we transfer your refund directly to your personal <strong>bKash, Nagad, Rocket, or Bank account</strong> within 24 to 48 hours after our quality team verifies the return package.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="rounded-2xl border border-stone-200/90 overflow-hidden bg-stone-50/60 transition-all" :class="activeFaq === 4 ? 'border-rose-300 bg-rose-50/20 shadow-2xs' : 'hover:border-stone-300'">
                <button type="button" @click="activeFaq = activeFaq === 4 ? null : 4" class="w-full p-4 sm:p-5 text-left font-bold text-sm sm:text-base text-stone-900 flex items-center justify-between gap-4 cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 text-xs font-bold flex items-center justify-center shrink-0">Q4</span>
                        <span>Is there any return shipping fee for damaged or incorrect items?</span>
                    </span>
                    <svg class="w-5 h-5 text-stone-400 shrink-0 transition-transform duration-200" :class="activeFaq === 4 ? 'rotate-180 text-rose-600' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="activeFaq === 4" x-collapse x-cloak class="px-4 sm:px-5 pb-5 pt-1 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-200/50">
                    <strong>No, it is 100% Free.</strong> If the issue was caused by shipping damage, defective packaging, or an error by our packing team, {{ $siteName }} covers all courier and pickup costs.
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="rounded-2xl border border-stone-200/90 overflow-hidden bg-stone-50/60 transition-all" :class="activeFaq === 5 ? 'border-rose-300 bg-rose-50/20 shadow-2xs' : 'hover:border-stone-300'">
                <button type="button" @click="activeFaq = activeFaq === 5 ? null : 5" class="w-full p-4 sm:p-5 text-left font-bold text-sm sm:text-base text-stone-900 flex items-center justify-between gap-4 cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 text-xs font-bold flex items-center justify-center shrink-0">Q5</span>
                        <span>Can opened cosmetics or skincare items be returned?</span>
                    </span>
                    <svg class="w-5 h-5 text-stone-400 shrink-0 transition-transform duration-200" :class="activeFaq === 5 ? 'rotate-180 text-rose-600' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="activeFaq === 5" x-collapse x-cloak class="px-4 sm:px-5 pb-5 pt-1 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-200/50">
                    To maintain strict cosmetic hygiene standards and ensure the safety of every customer, products with broken security seals or used cosmetics cannot be returned unless an intrinsic manufacturer defect or transit leakage is proven upon opening.
                </div>
            </div>

            <!-- FAQ 6 -->
            <div class="rounded-2xl border border-stone-200/90 overflow-hidden bg-stone-50/60 transition-all" :class="activeFaq === 6 ? 'border-rose-300 bg-rose-50/20 shadow-2xs' : 'hover:border-stone-300'">
                <button type="button" @click="activeFaq = activeFaq === 6 ? null : 6" class="w-full p-4 sm:p-5 text-left font-bold text-sm sm:text-base text-stone-900 flex items-center justify-between gap-4 cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 text-xs font-bold flex items-center justify-center shrink-0">Q6</span>
                        <span>How do I start a return or exchange request right now?</span>
                    </span>
                    <svg class="w-5 h-5 text-stone-400 shrink-0 transition-transform duration-200" :class="activeFaq === 6 ? 'rotate-180 text-rose-600' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="activeFaq === 6" x-collapse x-cloak class="px-4 sm:px-5 pb-5 pt-1 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-200/50">
                    Simply send a message to our WhatsApp support team at <strong>{{ $sitePhone }}</strong> with your Order Number and photos/video of the issue. Our support team will guide you through the doorstep pickup process immediately.
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Direct Support CTA Card -->
<section class="py-12 md:py-16 bg-stone-900 text-white relative overflow-hidden">
    <div class="container-app max-w-4xl relative z-10 text-center px-4">
        <div class="w-14 h-14 rounded-2xl bg-rose-600/20 border border-rose-500/30 text-rose-400 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold font-display mb-3">Need Help with a Return or Refund?</h2>
        <p class="text-xs sm:text-sm md:text-base text-stone-400 max-w-xl mx-auto mb-8 leading-relaxed">
            Our customer support specialists are available daily to assist you with quick replacements, doorstep pickups, and fast refunds.
        </p>

        <div class="flex flex-wrap justify-center items-center gap-3 sm:gap-4">
            <!-- WhatsApp Button -->
            <a href="https://wa.me/{{ $waNum }}?text={{ urlencode('Hello ShohojKena Team, I would like to request a return / refund for my order.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition-all shadow-md active:scale-95">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.739-1.446L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.449 5.549 0 10.061-4.512 10.063-10.062.001-2.69-1.047-5.216-2.951-7.121C16.48 1.517 13.958.468 11.268.468c-5.551 0-10.065 4.513-10.068 10.064-.001 1.848.493 3.64 1.429 5.223L1.616 22l6.43-1.686zM17.51 14.94c-.29-.145-1.713-.845-1.979-.942-.266-.097-.459-.145-.653.145-.193.29-.75.942-.919 1.134-.168.19-.338.212-.627.067-.29-.145-1.223-.45-2.33-1.439-.861-.767-1.443-1.715-1.612-2.005-.169-.29-.018-.447.127-.591.13-.13.29-.338.435-.507.145-.168.193-.29.29-.483.097-.193.048-.361-.024-.507-.072-.145-.653-1.573-.895-2.152-.236-.569-.475-.492-.653-.502-.17-.008-.363-.01-.556-.01-.193 0-.507.072-.773.361-.266.29-1.014.99-1.014 2.415 0 1.425 1.038 2.802 1.182 2.996.145.193 2.04 3.114 4.944 4.369.69.298 1.23.476 1.65.61.694.22 1.326.19 1.825.115.556-.083 1.713-.699 1.953-1.374.24-.675.24-1.253.169-1.374-.072-.121-.266-.19-.556-.335z"/></svg>
                <span>WhatsApp Support</span>
            </a>

            <!-- Phone Call Button -->
            @if($sitePhone)
            <a href="tel:{{ $sitePhone }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs sm:text-sm transition-all shadow-md active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>Call {{ $sitePhone }}</span>
            </a>
            @endif

            <!-- Contact Page Link -->
            <a href="{{ route('page.contact') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-stone-800 hover:bg-stone-700 text-stone-200 font-bold text-xs sm:text-sm transition-all border border-stone-700">
                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Contact Form</span>
            </a>
        </div>
    </div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-rose-600/10 rounded-full blur-3xl pointer-events-none"></div>
</section>
@endsection
