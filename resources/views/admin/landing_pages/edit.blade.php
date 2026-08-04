@extends('layouts.admin')

@section('title', 'Edit Landing Page')
@section('page_title', 'Edit Landing Page')

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.landing_pages.index') }}" class="inline-flex items-center gap-1.5 text-sm text-stone-500 hover:text-stone-900 transition-colors">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"></path></svg>
 Back to Landing Pages
 </a>
</div>

<form method="POST" action="{{ route('admin.landing_pages.update', $landingPage->id) }}" enctype="multipart/form-data" class="space-y-8 pb-12">
 @csrf
 @method('PUT')

 @if ($errors->any())
 <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl">
 <div class="flex">
 <div class="flex-shrink-0">
 <svg class="h-5 h-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
 </div>
 <div class="ml-3">
 <h3 class="text-sm font-semibold text-red-800">There were errors with your submission:</h3>
 <ul class="mt-2 list-disc list-inside text-xs text-red-700">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 </div>
 </div>
 @endif

 <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
 
 <!-- Left Panel: Form Sections -->
 <div class="lg:col-span-2 space-y-8">
 
 <!-- Section 1: Basic Information -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <div class="flex items-center gap-2 border-b border-stone-100 pb-3">
 <span class="p-1.5 bg-rose-50 text-rose-500 rounded-lg">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 7.5h.008v.008H12V7.5zM12 12h.008v.008H12V12zm0 4.5h.008v.008H12v-.008zm-6-9h.008v.008H6V7.5zM6 12h.008v.008H6V12zm0 4.5h.008v.008H6v-.008zm12-9h.008v.008H18V7.5zM18 12h.008v.008H18V12zm0 4.5h.008v.008H18v-.008z"></path></svg>
 </span>
 <h3 class="font-bold text-stone-900 text-lg">Basic Information</h3>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
 <div class="space-y-1.5">
 <label for="title" class="text-sm font-semibold text-stone-700">Landing Page Title <span class="text-red-500">*</span></label>
 <input type="text" name="title" id="title" value="{{ old('title', $landingPage->title) }}" required class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. Glowing Skin Combo">
 </div>

 <div class="space-y-1.5">
 <label for="slug" class="text-sm font-semibold text-stone-700">Slug (URL endpoint) <span class="text-red-500">*</span></label>
 <div class="flex">
 <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-stone-300 bg-stone-50 text-stone-500 text-xs font-mono">/lp/</span>
 <input type="text" name="slug" id="slug" value="{{ old('slug', $landingPage->slug) }}" required class="w-full rounded-r-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="skin-combo-offer">
 </div>
 </div>
 </div>

 <div class="space-y-1.5">
 <label for="subtitle" class="text-sm font-semibold text-stone-700">Sub-headline / Punchy Tagline</label>
 <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle', $landingPage->subtitle) }}" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. Buy 1 Get 1 Free + Free Delivery inside Dhaka today only!">
 </div>

 <div class="space-y-1.5">
 <label for="alert_text" class="text-sm font-semibold text-stone-700">Top Alert Bar Announcement</label>
 <input type="text" name="alert_text" id="alert_text" value="{{ old('alert_text', $landingPage->alert_text) }}" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. FLASH SALE: 50% Off Today. Only 12 items left!">
 </div>

 <div class="space-y-1.5">
 <label for="description" class="text-sm font-semibold text-stone-700">Sales Copy / Main Description</label>
 <textarea name="description" id="description" rows="5" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="Describe your product advantages, ingredients... (HTML allowed)">{{ old('description', $landingPage->description) }}</textarea>
 </div>
 </div>

 <!-- Section 2: Product Features & Benefits -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <div class="flex justify-between items-center border-b border-stone-100 pb-3">
 <div class="flex items-center gap-2">
 <span class="p-1.5 bg-rose-50 text-rose-500 rounded-lg">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.635 2.349-1.6 2.972a.75.75 0 0 0-.287.419C18.6 16.7 17.65 17.65 16 18c-.294.07-.514.283-.588.582l-.177.712a10.08 10.08 0 0 1-6.47 0l-.178-.712c-.074-.3-.294-.513-.588-.582-1.649-.35-2.6-1.3-2.513-2.6a.75.75 0 0 0-.287-.419C4.635 14.349 4 13.268 4 12c0-1.268.635-2.349 1.6-2.972a.75.75 0 0 0 .287-.419C5.783 7.3 6.74 6.36 8.35 6a.75.75 0 0 0 .588-.582l.178-.712a10.085 10.085 0 0 1 6.47 0l.178.712c.074.3.294.513.588.582 1.609.351 2.6 1.3 2.513 2.6a.75.75 0 0 0 .287.419c.965.623 1.6 1.704 1.6 2.972z"></path></svg>
 </span>
 <h3 class="font-bold text-stone-900 text-lg">Product Highlights / Features</h3>
 </div>
 <button type="button" onclick="addFeatureRow()" class="text-xs font-semibold text-rose-500 hover:text-rose-600 bg-rose-50 hover:bg-rose-100/80 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
 + Add Highlight
 </button>
 </div>

 <div id="features-container" class="space-y-4">
 @if(!empty($landingPage->features))
 @foreach($landingPage->features as $idx => $feat)
 <div class="flex flex-col md:flex-row gap-4 p-4 rounded-xl border border-stone-200 bg-stone-50/50 relative" id="feature-row-{{ $idx }}">
 <button type="button" onclick="removeElement('feature-row-{{ $idx }}')" class="absolute top-2 right-2 text-stone-400 hover:text-red-500">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 <div class="w-full md:w-1/3 space-y-2">
 <label class="text-xs font-semibold text-stone-600">Feature Icon / Image</label>
 @if(!empty($feat['image']))
 <div class="flex items-center gap-2 mb-1.5">
 <img src="{{ asset($feat['image']) }}" class="w-8 h-8 rounded-lg object-cover border border-stone-200">
 <span class="text-[10px] text-stone-400 truncate">Current Icon</span>
 </div>
 @endif
 <input type="hidden" name="features[{{ $idx }}][existing_image]" value="{{ $feat['image'] ?? '' }}">
 <input type="file" name="features[{{ $idx }}][image]" class="w-full text-xs text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300">
 </div>
 <div class="w-full md:w-2/3 space-y-3">
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Headline <span class="text-red-500">*</span></label>
 <input type="text" name="features[{{ $idx }}][title]" value="{{ $feat['title'] }}" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Details / Description</label>
 <input type="text" name="features[{{ $idx }}][desc]" value="{{ $feat['desc'] ?? '' }}" class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500">
 </div>
 </div>
 </div>
 @endforeach
 @endif
 </div>
 </div>

 <!-- Section 3: Media & Video -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <div class="flex items-center gap-2 border-b border-stone-100 pb-3">
 <span class="p-1.5 bg-rose-50 text-rose-500 rounded-lg">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path></svg>
 </span>
 <h3 class="font-bold text-stone-900 text-lg">Page Media & Gallery</h3>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
 <div class="space-y-1.5">
 <label for="banner" class="text-sm font-semibold text-stone-700">Top Sales Banner Image</label>
 @if($landingPage->banner)
 <div class="mb-2">
 <img src="{{ asset($landingPage->banner) }}" class="w-48 h-24 rounded-xl object-cover border border-stone-200">
 <span class="text-[10px] text-stone-400">Current Banner</span>
 </div>
 @endif
 <input type="file" name="banner" id="banner" class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm focus:border-rose-500 focus:ring-rose-500">
 </div>

 <div class="space-y-1.5">
 <label for="video_url" class="text-sm font-semibold text-stone-700">Product Video URL (YouTube)</label>
 <input type="text" name="video_url" id="video_url" value="{{ old('video_url', $landingPage->video_url) }}" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. https://www.youtube.com/watch?v=dQw4w9WgXcQ">
 </div>
 </div>

 <div class="space-y-1.5">
 <label for="gallery_images" class="text-sm font-semibold text-stone-700">Add Gallery Images</label>
 @if(!empty($landingPage->images))
 <div class="flex flex-wrap gap-3 mb-3">
 @foreach($landingPage->images as $imgIdx => $img)
 <div class="relative group w-20 h-20 rounded-lg overflow-hidden border border-stone-200">
 <img src="{{ asset($img) }}" class="w-full h-full object-cover">
 <!-- Keep track of currently active image links in hidden fields -->
 <input type="hidden" name="existing_gallery[]" value="{{ $img }}">
 </div>
 @endforeach
 </div>
 @endif
 <input type="file" name="gallery_images[]" id="gallery_images" multiple class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm focus:border-rose-500 focus:ring-rose-500">
 <span class="text-[10px] text-stone-400 block">Uploading files here will APPEND to the existing gallery images.</span>
 </div>
 </div>

 <!-- Section 4: Social Proof Reviews -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <div class="flex justify-between items-center border-b border-stone-100 pb-3">
 <div class="flex items-center gap-2">
 <span class="p-1.5 bg-rose-50 text-rose-500 rounded-lg">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499c-.105-.347-.592-.347-.697 0L10.16 5.861a.801.801 0 01-.611.554L7.14 6.737c-.365.053-.51.503-.243.76l1.83 1.784a.804.804 0 01.23.709l-.432 2.385c-.066.366.32.646.647.472L12 11.472l2.038 1.071c.327.174.713-.106.647-.472l-.432-2.385a.804.804 0 01.23-.709l1.83-1.784c.267-.257.122-.707-.243-.76l-2.408-.322a.801.801 0 01-.611-.554L11.48 3.5z"></path></svg>
 </span>
 <h3 class="font-bold text-stone-900 text-lg">Customer Testimonials / Reviews</h3>
 </div>
 <button type="button" onclick="addReviewRow()" class="text-xs font-semibold text-rose-500 hover:text-rose-600 bg-rose-50 hover:bg-rose-100/80 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
 + Add Review
 </button>
 </div>

 <div id="reviews-container" class="space-y-4">
 @if(!empty($landingPage->reviews))
 @foreach($landingPage->reviews as $idx => $review)
 <div class="flex flex-col md:flex-row gap-4 p-4 rounded-xl border border-stone-200 bg-stone-50/50 relative" id="review-row-{{ $idx }}">
 <button type="button" onclick="removeElement('review-row-{{ $idx }}')" class="absolute top-2 right-2 text-stone-400 hover:text-red-500">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 <div class="w-full md:w-1/4 space-y-3">
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Avatar Image</label>
 @if(!empty($review['avatar']))
 <div class="flex items-center gap-2 mb-1">
 <img src="{{ asset($review['avatar']) }}" class="w-6 h-6 rounded-full object-cover">
 <span class="text-[9px] text-stone-400">Current</span>
 </div>
 @endif
 <input type="hidden" name="reviews[{{ $idx }}][existing_avatar]" value="{{ $review['avatar'] ?? '' }}">
 <input type="file" name="reviews[{{ $idx }}][avatar]" class="w-full text-[10px] text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Rating <span class="text-red-500">*</span></label>
 <select name="reviews[{{ $idx }}][rating]" class="w-full rounded-lg border border-stone-300 px-2 py-1 text-xs focus:border-rose-500 focus:ring-rose-500">
 <option value="5" {{ ($review['rating'] ?? 5) == 5 ? 'selected' : '' }}>5 Stars </option>
 <option value="4" {{ ($review['rating'] ?? 5) == 4 ? 'selected' : '' }}>4 Stars </option>
 <option value="3" {{ ($review['rating'] ?? 5) == 3 ? 'selected' : '' }}>3 Stars </option>
 <option value="2" {{ ($review['rating'] ?? 5) == 2 ? 'selected' : '' }}>2 Stars </option>
 <option value="1" {{ ($review['rating'] ?? 5) == 1 ? 'selected' : '' }}>1 Star </option>
 </select>
 </div>
 </div>
 <div class="w-full md:w-3/4 space-y-3">
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Reviewer Name <span class="text-red-500">*</span></label>
 <input type="text" name="reviews[{{ $idx }}][name]" value="{{ $review['name'] }}" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Comment / Review Content <span class="text-red-500">*</span></label>
 <input type="text" name="reviews[{{ $idx }}][comment]" value="{{ $review['comment'] ?? '' }}" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500">
 </div>
 </div>
 </div>
 @endforeach
 @endif
 </div>
 </div>

 <!-- Section 5: FAQs -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <div class="flex justify-between items-center border-b border-stone-100 pb-3">
 <div class="flex items-center gap-2">
 <span class="p-1.5 bg-rose-50 text-rose-500 rounded-lg">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"></path></svg>
 </span>
 <h3 class="font-bold text-stone-900 text-lg">Frequently Asked Questions (FAQs)</h3>
 </div>
 <button type="button" onclick="addFaqRow()" class="text-xs font-semibold text-rose-500 hover:text-rose-600 bg-rose-50 hover:bg-rose-100/80 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
 + Add FAQ
 </button>
 </div>

 <div id="faqs-container" class="space-y-4">
 @if(!empty($landingPage->faqs))
 @foreach($landingPage->faqs as $idx => $faq)
 <div class="p-4 rounded-xl border border-stone-200 bg-stone-50/50 relative space-y-3" id="faq-row-{{ $idx }}">
 <button type="button" onclick="removeElement('faq-row-{{ $idx }}')" class="absolute top-2 right-2 text-stone-400 hover:text-red-500">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 <div class="space-y-1 pr-6">
 <label class="text-xs font-semibold text-stone-600">Question <span class="text-red-500">*</span></label>
 <input type="text" name="faqs[{{ $idx }}][q]" value="{{ $faq['q'] }}" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Answer / Reply <span class="text-red-500">*</span></label>
 <textarea name="faqs[{{ $idx }}][a]" required rows="2" class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500">{{ $faq['a'] }}</textarea>
 </div>
 </div>
 @endforeach
 @endif
 </div>
 </div>
 
 </div>

 <!-- Right Panel -->
 <div class="space-y-8">
 
 <!-- Widget 1: Publish & Status -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <h3 class="font-bold text-stone-900 text-base border-b border-stone-100 pb-3">Publish Settings</h3>
 
 <div class="space-y-4">
 <div class="flex items-center justify-between">
 <label for="status" class="text-sm font-semibold text-stone-700">Active Status</label>
 <input type="checkbox" name="status" id="status" value="1" {{ $landingPage->status ? 'checked' : '' }} class="rounded border-stone-300 text-rose-500 focus:ring-rose-500 h-4 w-4">
 </div>
 </div>

 <div class="pt-2">
 <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md text-sm text-center">
 Update Landing Page
 </button>
 <a href="{{ route('landing.show', $landingPage->slug) }}" target="_blank" class="w-full mt-3 inline-block bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold py-2.5 px-6 rounded-xl transition-all text-xs text-center border border-stone-200">
 View Public Page ↗
 </a>
 </div>
 </div>

 <!-- Widget 2: Product & Pricing -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <h3 class="font-bold text-stone-900 text-base border-b border-stone-100 pb-3">Product & Pricing</h3>

 <div class="space-y-4">
 <div class="space-y-1.5">
 <label for="product_id" class="text-sm font-semibold text-stone-700">Linked Product <span class="text-red-500">*</span></label>
 <select name="product_id" id="product_id" required class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500">
 @foreach($products as $prod)
 <option value="{{ $prod->id }}" {{ $landingPage->product_id == $prod->id ? 'selected' : '' }} data-price="{{ $prod->price }}" data-discount="{{ $prod->discount_price }}">
 {{ $prod->name }} (Price: {{ getSetting('currency_symbol', '$') }}{{ $prod->price }})
 </option>
 @endforeach
 </select>
 </div>

 <div class="border-t border-stone-100 pt-4 space-y-3">
 <p class="text-xs font-semibold text-stone-500">Price Overrides (Optional):</p>
 <div class="grid grid-cols-2 gap-4">
 <div class="space-y-1.5">
 <label for="custom_price" class="text-xs text-stone-600">Original Price</label>
 <input type="number" step="0.01" name="custom_price" id="custom_price" value="{{ $landingPage->custom_price }}" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="Old Price">
 </div>
 <div class="space-y-1.5">
 <label for="custom_discount_price" class="text-xs text-stone-600">Offer Price</label>
 <input type="number" step="0.01" name="custom_discount_price" id="custom_discount_price" value="{{ $landingPage->custom_discount_price }}" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="Offer Price">
 </div>
 </div>
 </div>
 </div>
 </div>

 <!-- Widget 3: Shipping Config -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <h3 class="font-bold text-stone-900 text-base border-b border-stone-100 pb-3">Shipping Cost (Overrides)</h3>

 <div class="space-y-4">
 <div class="grid grid-cols-2 gap-4">
 <div class="space-y-1.5">
 <label for="shipping_inside_charge" class="text-xs text-stone-600">Inside Dhaka</label>
 <input type="number" name="shipping_inside_charge" id="shipping_inside_charge" value="{{ $landingPage->shipping_inside_charge }}" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="60">
 </div>
 <div class="space-y-1.5">
 <label for="shipping_outside_charge" class="text-xs text-stone-600">Outside Dhaka</label>
 <input type="number" name="shipping_outside_charge" id="shipping_outside_charge" value="{{ $landingPage->shipping_outside_charge }}" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="120">
 </div>
 </div>
 </div>
 </div>

 <!-- Widget 4: Urgency & Timer -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <h3 class="font-bold text-stone-900 text-base border-b border-stone-100 pb-3">Urgency & Countdown</h3>

 <div class="space-y-4">
 <div class="flex items-center justify-between">
 <label for="show_countdown" class="text-sm font-semibold text-stone-700">Enable Countdown</label>
 <input type="checkbox" name="show_countdown" id="show_countdown" value="1" {{ $landingPage->show_countdown ? 'checked' : '' }} class="rounded border-stone-300 text-rose-500 focus:ring-rose-500 h-4 w-4" onchange="toggleCountdownInput()">
 </div>

 <div id="countdown-date-wrapper" class="space-y-1.5 {{ $landingPage->show_countdown ? '' : 'hidden' }}">
 <label for="countdown_datetime" class="text-xs text-stone-600">Countdown End Time</label>
 <input type="datetime-local" name="countdown_datetime" id="countdown_datetime" value="{{ $landingPage->countdown_datetime ? $landingPage->countdown_datetime->format('Y-m-d\TH:i') : '' }}" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-xs focus:border-rose-500 focus:ring-rose-500">
 </div>
 </div>
 </div>

 <!-- Widget 5: Marketing Tracking -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <h3 class="font-bold text-stone-900 text-base border-b border-stone-100 pb-3">Ad Pixel Tracking</h3>

 <div class="space-y-4">
 <div class="space-y-1.5">
 <label for="fb_pixel_id" class="text-sm font-semibold text-stone-700">Facebook Pixel ID</label>
 <input type="text" name="fb_pixel_id" id="fb_pixel_id" value="{{ $landingPage->fb_pixel_id }}" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. 1234567890">
 </div>

 <div class="space-y-1.5">
 <label for="tiktok_pixel_id" class="text-sm font-semibold text-stone-700">TikTok Pixel ID</label>
 <input type="text" name="tiktok_pixel_id" id="tiktok_pixel_id" value="{{ $landingPage->tiktok_pixel_id }}" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. C5LMT2BC90N1G">
 </div>
 </div>
 </div>

 <!-- Widget 6: Real-time Fake Purchase Popups (Urgency) -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <div class="flex justify-between items-center border-b border-stone-100 pb-3">
 <h3 class="font-bold text-stone-900 text-base">Purchase Popups</h3>
 <button type="button" onclick="addPurchaseRow()" class="text-xs font-semibold text-rose-500 hover:text-rose-600 bg-rose-50 hover:bg-rose-100/80 px-2 py-1 rounded transition-colors">
 + Add
 </button>
 </div>

 <div id="purchases-container" class="space-y-3">
 @if(!empty($landingPage->recent_purchases))
 @foreach($landingPage->recent_purchases as $idx => $purchase)
 <div class="flex gap-2 items-center rounded-lg border border-stone-200 bg-stone-50 p-2 relative" id="purchase-row-{{ $idx }}">
 <div class="w-1/3">
 <input type="text" name="recent_purchases[{{ $idx }}][name]" value="{{ $purchase['name'] }}" required class="w-full rounded border-stone-300 px-1.5 py-1 text-[10px]">
 </div>
 <div class="w-1/3">
 <input type="text" name="recent_purchases[{{ $idx }}][location]" value="{{ $purchase['location'] ?? '' }}" class="w-full rounded border-stone-300 px-1.5 py-1 text-[10px]">
 </div>
 <div class="w-1/3 pr-6">
 <input type="text" name="recent_purchases[{{ $idx }}][time]" value="{{ $purchase['time'] ?? '' }}" class="w-full rounded border-stone-300 px-1.5 py-1 text-[10px]">
 </div>
 <button type="button" onclick="removeElement('purchase-row-{{ $idx }}')" class="absolute right-1 text-stone-400 hover:text-red-500">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 </div>
 @endforeach
 @endif
 </div>
 </div>

 <!-- Widget 7: Page Styling -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <h3 class="font-bold text-stone-900 text-base border-b border-stone-100 pb-3">Aesthetic Settings</h3>

 <div class="space-y-4">
 <div class="space-y-1.5">
 <label for="theme_color" class="text-sm font-semibold text-stone-700">Primary Color Theme</label>
 <div class="flex gap-3 items-center">
 <input type="color" name="theme_color" id="theme_color" value="{{ $landingPage->theme_color ?? '#e11d48' }}" class="w-12 h-10 rounded-lg border border-stone-300 p-1 cursor-pointer">
 <span class="text-xs text-stone-500">Pick a color theme matching your product.</span>
 </div>
 </div>
 </div>
 </div>

 </div>
 </div>
</form>

<script>
 // Keep track of counts to prevent key collisions
 let featureIndex = {{ !empty($landingPage->features) ? count($landingPage->features) : 0 }};
 let reviewIndex = {{ !empty($landingPage->reviews) ? count($landingPage->reviews) : 0 }};
 let faqIndex = {{ !empty($landingPage->faqs) ? count($landingPage->faqs) : 0 }};
 let purchaseIndex = {{ !empty($landingPage->recent_purchases) ? count($landingPage->recent_purchases) : 0 }};

 function addFeatureRow() {
 const container = document.getElementById('features-container');
 const html = `
 <div class="flex flex-col md:flex-row gap-4 p-4 rounded-xl border border-stone-200 bg-stone-50/50 relative" id="feature-row-${featureIndex}">
 <button type="button" onclick="removeElement('feature-row-${featureIndex}')" class="absolute top-2 right-2 text-stone-400 hover:text-red-500">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 <div class="w-full md:w-1/3 space-y-1">
 <label class="text-xs font-semibold text-stone-600">Feature Icon / Image</label>
 <input type="file" name="features[${featureIndex}][image]" class="w-full text-xs text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300">
 </div>
 <div class="w-full md:w-2/3 space-y-3">
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Headline <span class="text-red-500">*</span></label>
 <input type="text" name="features[${featureIndex}][title]" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. 100% Organic Ingredients">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Details / Description</label>
 <input type="text" name="features[${featureIndex}][desc]" class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. Made from pure plant extracts without any toxic chemicals.">
 </div>
 </div>
 </div>
 `;
 container.insertAdjacentHTML('beforeend', html);
 featureIndex++;
 }

 function addReviewRow() {
 const container = document.getElementById('reviews-container');
 const html = `
 <div class="flex flex-col md:flex-row gap-4 p-4 rounded-xl border border-stone-200 bg-stone-50/50 relative" id="review-row-${reviewIndex}">
 <button type="button" onclick="removeElement('review-row-${reviewIndex}')" class="absolute top-2 right-2 text-stone-400 hover:text-red-500">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 <div class="w-full md:w-1/4 space-y-3">
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Avatar Image</label>
 <input type="file" name="reviews[${reviewIndex}][avatar]" class="w-full text-[10px] text-stone-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Rating <span class="text-red-500">*</span></label>
 <select name="reviews[${reviewIndex}][rating]" class="w-full rounded-lg border border-stone-300 px-2 py-1 text-xs focus:border-rose-500 focus:ring-rose-500">
 <option value="5" selected>5 Stars </option>
 <option value="4">4 Stars </option>
 <option value="3">3 Stars </option>
 <option value="2">2 Stars </option>
 <option value="1">1 Star </option>
 </select>
 </div>
 </div>
 <div class="w-full md:w-3/4 space-y-3">
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Reviewer Name <span class="text-red-500">*</span></label>
 <input type="text" name="reviews[${reviewIndex}][name]" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. Sumaya Khan">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Comment / Review Content <span class="text-red-500">*</span></label>
 <input type="text" name="reviews[${reviewIndex}][comment]" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. Product was original. Delivery inside Dhaka was done within 24 hours. Highly recommended!">
 </div>
 </div>
 </div>
 `;
 container.insertAdjacentHTML('beforeend', html);
 reviewIndex++;
 }

 function addFaqRow() {
 const container = document.getElementById('faqs-container');
 const html = `
 <div class="p-4 rounded-xl border border-stone-200 bg-stone-50/50 relative space-y-3" id="faq-row-${faqIndex}">
 <button type="button" onclick="removeElement('faq-row-${faqIndex}')" class="absolute top-2 right-2 text-stone-400 hover:text-red-500">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 <div class="space-y-1 pr-6">
 <label class="text-xs font-semibold text-stone-600">Question <span class="text-red-500">*</span></label>
 <input type="text" name="faqs[${faqIndex}][q]" required class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. What is the delivery charge?">
 </div>
 <div class="space-y-1">
 <label class="text-xs font-semibold text-stone-600">Answer / Reply <span class="text-red-500">*</span></label>
 <textarea name="faqs[${faqIndex}][a]" required rows="2" class="w-full rounded-lg border border-stone-300 px-3 py-1.5 text-xs focus:border-rose-500 focus:ring-rose-500" placeholder="e.g. Delivery charge inside city $60, and outside city $120."></textarea>
 </div>
 </div>
 `;
 container.insertAdjacentHTML('beforeend', html);
 faqIndex++;
 }

 function addPurchaseRow() {
 const container = document.getElementById('purchases-container');
 const html = `
 <div class="flex gap-2 items-center rounded-lg border border-stone-200 bg-stone-50 p-2 relative" id="purchase-row-${purchaseIndex}">
 <div class="w-1/3">
 <input type="text" name="recent_purchases[${purchaseIndex}][name]" required class="w-full rounded border-stone-300 px-1.5 py-1 text-[10px]" placeholder="Name: Nipa">
 </div>
 <div class="w-1/3">
 <input type="text" name="recent_purchases[${purchaseIndex}][location]" class="w-full rounded border-stone-300 px-1.5 py-1 text-[10px]" placeholder="City: Sylhet">
 </div>
 <div class="w-1/3 pr-6">
 <input type="text" name="recent_purchases[${purchaseIndex}][time]" class="w-full rounded border-stone-300 px-1.5 py-1 text-[10px]" placeholder="Time: 5m ago">
 </div>
 <button type="button" onclick="removeElement('purchase-row-${purchaseIndex}')" class="absolute right-1 text-stone-400 hover:text-red-500">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 </div>
 `;
 container.insertAdjacentHTML('beforeend', html);
 purchaseIndex++;
 }

 function removeElement(id) {
 const el = document.getElementById(id);
 if (el) el.remove();
 }

 function toggleCountdownInput() {
 const checked = document.getElementById('show_countdown').checked;
 const wrapper = document.getElementById('countdown-date-wrapper');
 if (checked) {
 wrapper.classList.remove('hidden');
 } else {
 wrapper.classList.add('hidden');
 }
 }

 // Auto-populate custom prices on product change
 document.getElementById('product_id').addEventListener('change', function() {
 const selected = this.options[this.selectedIndex];
 if (selected && selected.value) {
 const price = selected.getAttribute('data-price');
 const discount = selected.getAttribute('data-discount');
 
 document.getElementById('custom_price').value = price || '';
 document.getElementById('custom_discount_price').value = discount || '';
 }
 });

 // Populate dynamic rows on startup if empty
 window.addEventListener('DOMContentLoaded', () => {
 if (document.getElementById('features-container').children.length === 0) addFeatureRow();
 if (document.getElementById('reviews-container').children.length === 0) addReviewRow();
 if (document.getElementById('faqs-container').children.length === 0) addFaqRow();
 if (document.getElementById('purchases-container').children.length === 0) addPurchaseRow();
 });
</script>
@endsection
