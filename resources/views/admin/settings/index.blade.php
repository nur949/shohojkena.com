@extends('layouts.admin')

@section('title', 'Site & System Settings')
@section('page_title', 'System Settings')

@section('content')
@php
    $initialTab = 'general';
    if ($errors->hasAny(['site_logo', 'site_favicon'])) {
        $initialTab = 'branding';
    } elseif ($errors->hasAny(['currency_symbol', 'free_shipping_above', 'shipping_charge_inside', 'shipping_charge_outside', 'enable_order_limit'])) {
        $initialTab = 'shipping';
    } elseif ($errors->hasAny(['facebook_url', 'instagram_url', 'twitter_url', 'youtube_url', 'whatsapp_number', 'messenger_url'])) {
        $initialTab = 'social';
    } elseif ($errors->hasAny(['google_site_verification', 'google_analytics_id', 'facebook_pixel_id', 'custom_head_tags'])) {
        $initialTab = 'tracking';
    }
@endphp
<div x-data="{
    activeTab: '{{ $initialTab }}',
    isDirty: false,
    isSubmitting: false,
    logoPreview: null,
    faviconPreview: null,
    whatsappNum: '{{ getSetting('whatsapp_number', '') }}',
    copyToast: false,
    
    previewImage(event, type) {
        const file = event.target.files[0];
        if (file) {
            this.isDirty = true;
            const reader = new FileReader();
            reader.onload = (e) => {
                if (type === 'logo') this.logoPreview = e.target.result;
                if (type === 'favicon') this.faviconPreview = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    },
    
    copyToClipboard(text) {
        navigator.clipboard.writeText(text);
        this.copyToast = true;
        setTimeout(() => this.copyToast = false, 2500);
    },

    submitForm() {
        this.isSubmitting = true;
        this.$refs.settingsForm.submit();
    }
}" 
@input="isDirty = true"
@change="isDirty = true"
@keydown.window.ctrl.s.prevent="submitForm()"
@keydown.window.cmd.s.prevent="submitForm()"
class="max-w-7xl mx-auto space-y-6">

 <!-- Flash Notifications -->
 @if(session('success'))
 <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-4 flex items-center justify-between gap-4 text-emerald-800 dark:text-emerald-300 shadow-sm animate-fade-in-up">
 <div class="flex items-center gap-3">
 <div class="p-2 rounded-xl bg-emerald-500 text-white shrink-0 shadow-xs">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
 </svg>
 </div>
 <div>
 <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-950">Settings Saved</h4>
 <p class="text-sm font-medium mt-0.5">{{ session('success') }}</p>
 </div>
 </div>
 <button type="button" @click="show = false" class="text-emerald-700 hover:text-emerald-950 p-1.5 rounded-lg hover:bg-emerald-500/10 transition-colors">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
 </button>
 </div>
 @endif

 @if($errors->any())
 <div class="bg-rose-500/10 border border-rose-500/30 rounded-2xl p-4 text-rose-800 dark:text-rose-300 shadow-sm animate-fade-in-up">
 <div class="flex items-start gap-3">
 <div class="p-2 rounded-xl bg-rose-500 text-white shrink-0 mt-0.5 shadow-xs">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 </div>
 <div>
 <h4 class="text-xs font-bold uppercase tracking-wider text-rose-950">Validation Notice</h4>
 <ul class="text-xs mt-1 space-y-1 font-medium list-disc list-inside">
 @foreach($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 </div>
 </div>
 @endif

 <form x-ref="settingsForm" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" novalidate @submit="isSubmitting = true">
 @csrf

 <!-- Top Header & Save Bar -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex flex-col md:flex-row md:items-center justify-between gap-4 sticky top-4 z-20 backdrop-blur-md bg-white/95">
 <div class="flex items-center gap-3.5">
 <div class="p-3 rounded-2xl bg-gradient-to-br from-rose-50 to-rose-100 text-rose-600 border border-rose-200/60 shadow-xs shrink-0">
 <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.43l-1.003.828c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.43l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.991l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.645-.869L10.343 3.94z"></path>
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
 </svg>
 </div>
 <div>
 <div class="flex items-center gap-2">
 <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">System Settings</h1>
 <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-200">
 Live Store Config
 </span>
 </div>
 <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Manage store configuration, branding, shipping rates, rate limits, and integrations.</p>
 </div>
 </div>

 <div class="flex items-center gap-3 justify-end shrink-0">
 <span x-show="isDirty" x-cloak class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1.5 rounded-xl border border-amber-200 animate-pulse">
 <span class="w-2 h-2 rounded-full bg-amber-500"></span> Unsaved changes
 </span>
 <button type="submit" :disabled="isSubmitting" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-rose-500 to-rose-600 hover:from-rose-600 hover:to-rose-700 text-white text-xs sm:text-sm font-extrabold transition-all shadow-md hover:shadow-lg hover:shadow-rose-500/20 active:scale-95 cursor-pointer disabled:opacity-50">
 <svg x-show="!isSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
 </svg>
 <svg x-show="isSubmitting" x-cloak class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 <span x-text="isSubmitting ? 'Saving...' : 'Save All Changes'">Save All Changes</span>
 <span class="hidden lg:inline-block text-[10px] bg-rose-700/60 px-1.5 py-0.5 rounded text-rose-100 font-mono">Ctrl+S</span>
 </button>
 </div>
 </div>

 <!-- Main Responsive Layout Grid -->
 <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-6 items-start mt-6">
 
 <!-- Category Navigation Sidebar (Responsive Pill Bar on Mobile, Sticky Vertical Nav on Desktop) -->
 <aside class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-2 sm:p-3 space-y-1 lg:sticky lg:top-28">
 
 <!-- Category Section Header -->
 <div class="hidden lg:flex items-center justify-between px-3 py-2 text-stone-400 border-b border-stone-100 mb-1">
 <span class="text-[11px] font-black uppercase tracking-wider">Navigation Tabs</span>
 <span class="text-[10px] font-semibold text-stone-400">5 Modules</span>
 </div>

 <div class="flex flex-row lg:flex-col overflow-x-auto lg:overflow-visible gap-1.5 scrollbar-none pb-1 lg:pb-0">
 
 <!-- 1. General Settings Tab -->
 <button type="button" @click="activeTab = 'general'" 
 :class="activeTab === 'general' ? 'bg-rose-500 text-white font-bold shadow-md shadow-rose-500/20' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100 font-semibold'" 
 class="flex items-center justify-between px-4 py-3 rounded-xl text-xs sm:text-sm transition-all text-left whitespace-nowrap shrink-0 lg:w-full group">
 <div class="flex items-center gap-3 min-w-0">
 <div :class="activeTab === 'general' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-500 group-hover:bg-rose-50 group-hover:text-rose-500'" class="p-2 rounded-lg transition-colors shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
 </svg>
 </div>
 <div class="flex flex-col min-w-0">
 <span class="truncate">General Info</span>
 <span :class="activeTab === 'general' ? 'text-rose-100' : 'text-stone-400'" class="text-[10px] font-normal hidden lg:inline truncate">Site name, phone & copyright</span>
 </div>
 </div>
 @if($errors->hasAny(['site_name', 'site_tagline', 'site_email', 'site_phone', 'site_address', 'footer_text']))
 <span class="w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white shrink-0"></span>
 @endif
 </button>

 <!-- 2. Branding & Media -->
 <button type="button" @click="activeTab = 'branding'" 
 :class="activeTab === 'branding' ? 'bg-rose-500 text-white font-bold shadow-md shadow-rose-500/20' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100 font-semibold'" 
 class="flex items-center justify-between px-4 py-3 rounded-xl text-xs sm:text-sm transition-all text-left whitespace-nowrap shrink-0 lg:w-full group">
 <div class="flex items-center gap-3 min-w-0">
 <div :class="activeTab === 'branding' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-500 group-hover:bg-rose-50 group-hover:text-rose-500'" class="p-2 rounded-lg transition-colors shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
 </svg>
 </div>
 <div class="flex flex-col min-w-0">
 <span class="truncate">Branding & Media</span>
 <span :class="activeTab === 'branding' ? 'text-rose-100' : 'text-stone-400'" class="text-[10px] font-normal hidden lg:inline truncate">Header logo & browser favicon</span>
 </div>
 </div>
 @if($errors->hasAny(['site_logo', 'site_favicon']))
 <span class="w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white shrink-0"></span>
 @endif
 </button>

 <!-- 3. Shipping & Financial Limits -->
 <button type="button" @click="activeTab = 'shipping'" 
 :class="activeTab === 'shipping' ? 'bg-rose-500 text-white font-bold shadow-md shadow-rose-500/20' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100 font-semibold'" 
 class="flex items-center justify-between px-4 py-3 rounded-xl text-xs sm:text-sm transition-all text-left whitespace-nowrap shrink-0 lg:w-full group">
 <div class="flex items-center gap-3 min-w-0">
 <div :class="activeTab === 'shipping' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-500 group-hover:bg-rose-50 group-hover:text-rose-500'" class="p-2 rounded-lg transition-colors shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM18.75 18.75a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121 0 2.053-.822 2.197-1.939l1.002-7.697a1.125 1.125 0 00-1.11-1.264H5.105M7.5 14.25L5.105 5.25"/>
 </svg>
 </div>
 <div class="flex flex-col min-w-0">
 <span class="truncate">Shipping & Rates</span>
 <span :class="activeTab === 'shipping' ? 'text-rose-100' : 'text-stone-400'" class="text-[10px] font-normal hidden lg:inline truncate">Delivery fees & currency</span>
 </div>
 </div>
 @if($errors->hasAny(['currency_symbol', 'free_shipping_above', 'shipping_charge_inside', 'shipping_charge_outside', 'enable_order_limit']))
 <span class="w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white shrink-0"></span>
 @endif
 </button>

 <!-- 4. Social & Support -->
 <button type="button" @click="activeTab = 'social'" 
 :class="activeTab === 'social' ? 'bg-rose-500 text-white font-bold shadow-md shadow-rose-500/20' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100 font-semibold'" 
 class="flex items-center justify-between px-4 py-3 rounded-xl text-xs sm:text-sm transition-all text-left whitespace-nowrap shrink-0 lg:w-full group">
 <div class="flex items-center gap-3 min-w-0">
 <div :class="activeTab === 'social' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-500 group-hover:bg-rose-50 group-hover:text-rose-500'" class="p-2 rounded-lg transition-colors shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.074-.85c.243-.919.65-1.782 1.206-2.53C4.103 16.14 3 14.183 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
 </svg>
 </div>
 <div class="flex flex-col min-w-0">
 <span class="truncate">Social & Support</span>
 <span :class="activeTab === 'social' ? 'text-rose-100' : 'text-stone-400'" class="text-[10px] font-normal hidden lg:inline truncate">WhatsApp & social links</span>
 </div>
 </div>
 @if($errors->hasAny(['facebook_url', 'instagram_url', 'twitter_url', 'youtube_url', 'whatsapp_number', 'messenger_url']))
 <span class="w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white shrink-0"></span>
 @endif
 </button>

 <!-- 5. SEO & Tracking -->
 <button type="button" @click="activeTab = 'tracking'" 
 :class="activeTab === 'tracking' ? 'bg-rose-500 text-white font-bold shadow-md shadow-rose-500/20' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100 font-semibold'" 
 class="flex items-center justify-between px-4 py-3 rounded-xl text-xs sm:text-sm transition-all text-left whitespace-nowrap shrink-0 lg:w-full group">
 <div class="flex items-center gap-3 min-w-0">
 <div :class="activeTab === 'tracking' ? 'bg-white/20 text-white' : 'bg-stone-100 text-stone-500 group-hover:bg-rose-50 group-hover:text-rose-500'" class="p-2 rounded-lg transition-colors shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/>
 </svg>
 </div>
 <div class="flex flex-col min-w-0">
 <span class="truncate">SEO & Tracking</span>
 <span :class="activeTab === 'tracking' ? 'text-rose-100' : 'text-stone-400'" class="text-[10px] font-normal hidden lg:inline truncate">GA4, Pixel & Search Console</span>
 </div>
 </div>
 @if($errors->hasAny(['google_site_verification', 'google_analytics_id', 'facebook_pixel_id', 'custom_head_tags']))
 <span class="w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white shrink-0"></span>
 @endif
 </button>

 </div>
 </aside>

 <!-- Configuration Content Cards -->
 <main class="space-y-6">
 
 <!-- TAB 1: GENERAL INFORMATION -->
 <div x-show="activeTab === 'general'" x-cloak class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-6 lg:p-8 space-y-6 animate-fade-in-up">
 <div class="flex items-center gap-3 border-b border-stone-100 pb-5">
 <div class="p-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/>
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-bold text-stone-900">General Store Information</h2>
 <p class="text-xs text-stone-400 mt-0.5">Primary store credentials, communication phone numbers, email address, and footer copyright.</p>
 </div>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
 <!-- Site Name -->
 <div>
 <label class="label">Store / Site Name <span class="text-rose-500">*</span></label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 text-sm"></span>
 <input type="text" name="site_name" value="{{ getSetting('site_name') }}" class="input py-3 pl-10 pr-4" placeholder="e.g. ShohojKena" required>
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Displayed in browser headers, emails, and store header.</p>
 </div>

 <!-- Site Tagline -->
 <div>
 <label class="label">Store Tagline</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 text-sm"></span>
 <input type="text" name="site_tagline" value="{{ getSetting('site_tagline') }}" class="input py-3 pl-10 pr-4" placeholder="e.g. Premium E-commerce & Skincare Destination">
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Catchy slogan used in site metadata and search previews.</p>
 </div>

 <!-- Site Email -->
 <div>
 <label class="label">Customer Service Email <span class="text-rose-500">*</span></label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 text-sm">️</span>
 <input type="email" name="site_email" value="{{ getSetting('site_email') }}" class="input py-3 pl-10 pr-4" placeholder="support@shohojkena.com" required>
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Receives order notifications and customer inquiries.</p>
 </div>

 <!-- Site Phone -->
 <div>
 <label class="label">Hotline Phone Number <span class="text-rose-500">*</span></label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 text-sm"></span>
 <input type="text" name="site_phone" value="{{ getSetting('site_phone') }}" class="input py-3 pl-10 pr-4" placeholder="+8801700000000" required>
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Visible on top navbar and checkout helpline banners.</p>
 </div>

 <!-- Site Address -->
 <div class="md:col-span-2">
 <label class="label">Physical Store / Office Address</label>
 <textarea name="site_address" rows="3" class="input p-3.5" placeholder="Head office or warehouse location details">{{ getSetting('site_address') }}</textarea>
 <p class="text-[11px] text-stone-400 mt-1">Displayed in website footer and customer order invoices.</p>
 </div>

 <!-- Footer Text -->
 <div class="md:col-span-2">
 <label class="label">Footer Copyright Notice <span class="text-rose-500">*</span></label>
 <input type="text" name="footer_text" value="{{ getSetting('footer_text', '© ' . date('Y') . ' ShohojKena. All rights reserved.') }}" class="input p-3" required>
 <p class="text-[11px] text-stone-400 mt-1">Legal copyright string rendered at the bottom of every page.</p>
 </div>
 </div>
 </div>

 <!-- TAB 2: BRANDING & MEDIA -->
 <div x-show="activeTab === 'branding'" x-cloak class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-6 lg:p-8 space-y-6 animate-fade-in-up">
 <div class="flex items-center gap-3 border-b border-stone-100 pb-5">
 <div class="p-2.5 rounded-xl bg-pink-50 text-pink-600 border border-pink-100 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-bold text-stone-900">Brand Identity & Assets</h2>
 <p class="text-xs text-stone-400 mt-0.5">Upload high-resolution header logo, web icons, and browser favicons with real-time preview.</p>
 </div>
 </div>

 <div class="space-y-6 pt-2">
 <!-- Header Logo Card -->
 <div class="bg-stone-50/70 p-5 rounded-2xl border border-stone-200/80 space-y-4">
 <div class="flex items-center justify-between">
 <div>
 <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
 <span>Website Header Logo</span>
 <span class="text-[10px] bg-rose-100 text-rose-700 font-bold px-2 py-0.5 rounded-md uppercase">PNG / SVG / WEBP</span>
 </h3>
 <p class="text-xs text-stone-500 mt-0.5">Primary brand logo shown on light & dark headers. Max 2MB.</p>
 </div>
 </div>

 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
 <!-- Dark Background Container Preview -->
 <div class="bg-stone-950 p-6 rounded-xl border border-stone-800 flex flex-col items-center justify-center min-h-[120px] relative group overflow-hidden">
 <span class="absolute top-2 left-2 text-[9px] font-bold uppercase tracking-wider text-stone-400 bg-stone-900/80 px-2 py-0.5 rounded border border-stone-800">Dark Header Preview</span>
 <template x-if="logoPreview">
 <img :src="logoPreview" alt="Logo Preview" class="max-h-14 w-auto object-contain transition-transform group-hover:scale-105">
 </template>
 <template x-if="!logoPreview">
 @if(getSetting('site_logo'))
 <img src="{{ asset('storage/' . getSetting('site_logo')) }}" alt="Site Logo" class="max-h-14 w-auto object-contain transition-transform group-hover:scale-105">
 @else
 <div class="text-center py-2">
 <svg class="w-8 h-8 text-stone-600 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
 <span class="text-xs text-stone-400 font-semibold">No Logo Uploaded</span>
 </div>
 @endif
 </template>
 </div>

 <!-- Light Background Container Preview -->
 <div class="bg-white p-6 rounded-xl border border-stone-200 shadow-2xs flex flex-col items-center justify-center min-h-[120px] relative group overflow-hidden">
 <span class="absolute top-2 left-2 text-[9px] font-bold uppercase tracking-wider text-stone-500 bg-stone-100 px-2 py-0.5 rounded border border-stone-200">Light Header Preview</span>
 <template x-if="logoPreview">
 <img :src="logoPreview" alt="Logo Preview" class="max-h-14 w-auto object-contain transition-transform group-hover:scale-105">
 </template>
 <template x-if="!logoPreview">
 @if(getSetting('site_logo'))
 <img src="{{ asset('storage/' . getSetting('site_logo')) }}" alt="Site Logo" class="max-h-14 w-auto object-contain transition-transform group-hover:scale-105">
 @else
 <div class="text-center py-2">
 <svg class="w-8 h-8 text-stone-300 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
 <span class="text-xs text-stone-400 font-semibold">No Logo Uploaded</span>
 </div>
 @endif
 </template>
 </div>
 </div>

 <div class="pt-1">
 <label class="block text-xs font-bold text-stone-700 mb-1.5">Upload Replacement Logo File</label>
 <input type="file" name="site_logo" @change="previewImage($event, 'logo')" class="block w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-500 file:text-white hover:file:bg-rose-600 transition-all cursor-pointer bg-white rounded-xl border border-stone-200 p-1" accept="image/*">
 </div>
 </div>

 <!-- Favicon Card -->
 <div class="bg-stone-50/70 p-5 rounded-2xl border border-stone-200/80 space-y-4">
 <div class="flex items-center justify-between">
 <div>
 <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
 <span>Browser Favicon</span>
 <span class="text-[10px] bg-amber-100 text-amber-800 font-bold px-2 py-0.5 rounded-md uppercase">32x32 / ICO / PNG</span>
 </h3>
 <p class="text-xs text-stone-500 mt-0.5">Icon displayed in browser tab bar and bookmark lists. Max 1MB.</p>
 </div>
 </div>

 <div class="flex flex-col sm:flex-row items-center gap-4 bg-white p-4 rounded-xl border border-stone-200 shadow-2xs">
 <div class="w-16 h-16 rounded-xl bg-stone-100 border border-stone-200 flex items-center justify-center p-2 shrink-0 shadow-inner">
 <template x-if="faviconPreview">
 <img :src="faviconPreview" alt="Favicon Preview" class="w-8 h-8 object-contain">
 </template>
 <template x-if="!faviconPreview">
 @if(getSetting('site_favicon'))
 <img src="{{ asset('storage/' . getSetting('site_favicon')) }}" alt="Favicon" class="w-8 h-8 object-contain">
 @else
 <span class="text-[10px] text-stone-400 font-bold text-center">No Icon</span>
 @endif
 </template>
 </div>

 <div class="flex-1 w-full">
 <label class="block text-xs font-bold text-stone-700 mb-1.5">Select New Favicon File</label>
 <input type="file" name="site_favicon" @change="previewImage($event, 'favicon')" class="block w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-500 file:text-white hover:file:bg-rose-600 transition-all cursor-pointer bg-white rounded-xl border border-stone-200 p-1" accept="image/x-icon,image/png,image/gif,image/webp">
 </div>
 </div>
 </div>
 </div>
 </div>

 <!-- TAB 3: SHIPPING & SECURITY LIMITS -->
 <div x-show="activeTab === 'shipping'" x-cloak class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-6 lg:p-8 space-y-6 animate-fade-in-up">
 <div class="flex items-center gap-3 border-b border-stone-100 pb-5">
 <div class="p-2.5 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM18.75 18.75a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121 0 2.053-.822 2.197-1.939l1.002-7.697a1.125 1.125 0 00-1.11-1.264H5.105M7.5 14.25L5.105 5.25"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-bold text-stone-900">Shipping & Fraud Protection</h2>
 <p class="text-xs text-stone-400 mt-0.5">Delivery charges, currency symbol, free shipping threshold, and automated checkout rate limits.</p>
 </div>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
 <!-- Currency Symbol -->
 <div>
 <label class="label">Store Currency Symbol <span class="text-rose-500">*</span></label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-500 font-bold"></span>
 <input type="text" name="currency_symbol" value="{{ getSetting('currency_symbol', 'Tk ') }}" class="input py-3 pl-10 pr-4 font-bold" required>
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Symbol prefixed to prices (e.g. Tk , $, €).</p>
 </div>

 <!-- Free Shipping Above Threshold -->
 <div>
 <label class="label">Free Shipping Threshold ({{ getSetting('currency_symbol', 'Tk ') }}) <span class="text-rose-500">*</span></label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 font-bold">{{ getSetting('currency_symbol', 'Tk ') }}</span>
 <input type="number" name="free_shipping_above" value="{{ getSetting('free_shipping_above', 3000) }}" class="input py-3 pl-10 pr-4" required>
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Cart subtotals above this amount get 100% free delivery.</p>
 </div>

 <!-- Shipping Inside Dhaka -->
 <div>
 <label class="label">Shipping Charge (Inside Dhaka) <span class="text-rose-500">*</span></label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 font-bold">{{ getSetting('currency_symbol', 'Tk ') }}</span>
 <input type="number" name="shipping_charge_inside" value="{{ getSetting('shipping_charge_inside', 60) }}" class="input py-3 pl-10 pr-4" required>
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Standard local delivery fee within Dhaka city.</p>
 </div>

 <!-- Shipping Outside Dhaka -->
 <div>
 <label class="label">Shipping Charge (Outside Dhaka) <span class="text-rose-500">*</span></label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 font-bold">{{ getSetting('currency_symbol', 'Tk ') }}</span>
 <input type="number" name="shipping_charge_outside" value="{{ getSetting('shipping_charge_outside', 120) }}" class="input py-3 pl-10 pr-4" required>
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Courier shipping fee across other districts in Bangladesh.</p>
 </div>

 <!-- Anti-Spam Fraud Protection Card -->
 <div class="md:col-span-2 border-t border-stone-100 pt-5 mt-2 space-y-4">
 <div class="p-4 rounded-2xl bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent border border-amber-500/20">
 <div class="flex items-start gap-3">
 <div class="p-2 rounded-xl bg-amber-500 text-white shrink-0 shadow-xs mt-0.5">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286zm0 13.036h.008v.008H12v-.008z"/>
 </svg>
 </div>
 <div>
 <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-950">Anti-Spam & Fake Order Protection</h4>
 <p class="text-xs text-amber-900/90 mt-1 leading-relaxed">
 Protects your inventory from malicious bots and duplicate order spam by enforcing strict order rate limits based on customer phone number, browser cookies, and IP address.
 </p>
 </div>
 </div>
 </div>

 <div>
 <label class="label">Daily Order Rate Limiting Status</label>
 <div class="relative">
 <select name="enable_order_limit" class="input p-3 pr-10 appearance-none font-semibold">
 <option value="0" @selected(getSetting('enable_order_limit') == '0')> Disabled (Allow unlimited checkout submissions per user)</option>
 <option value="1" @selected(getSetting('enable_order_limit') == '1')> Enabled (Strict 1 completed order per Phone, Device & IP per 24h)</option>
 </select>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-stone-500">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>

 <!-- TAB 4: SOCIAL & SUPPORT -->
 <div x-show="activeTab === 'social'" x-cloak class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-6 lg:p-8 space-y-6 animate-fade-in-up">
 <div class="flex items-center gap-3 border-b border-stone-100 pb-5">
 <div class="p-2.5 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.074-.85c.243-.919.65-1.782 1.206-2.53C4.103 16.14 3 14.183 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-bold text-stone-900">Social Media & Live Support</h2>
 <p class="text-xs text-stone-400 mt-0.5">Link your official brand social profiles and configure instant WhatsApp & Messenger widgets.</p>
 </div>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
 <!-- Facebook Page -->
 <div>
 <label class="label">Facebook Page URL</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-blue-600 font-bold">f</span>
 <input type="url" name="facebook_url" value="{{ getSetting('facebook_url') }}" class="input py-3 pl-9 pr-4" placeholder="https://facebook.com/shohojkena">
 </div>
 </div>

 <!-- Instagram URL -->
 <div>
 <label class="label">Instagram Profile URL</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-pink-600 font-bold"></span>
 <input type="url" name="instagram_url" value="{{ getSetting('instagram_url') }}" class="input py-3 pl-10 pr-4" placeholder="https://instagram.com/shohojkena">
 </div>
 </div>

 <!-- Twitter URL -->
 <div>
 <label class="label">Twitter / X Handle URL</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-900 font-bold">𝕏</span>
 <input type="url" name="twitter_url" value="{{ getSetting('twitter_url') }}" class="input py-3 pl-9 pr-4" placeholder="https://x.com/shohojkena">
 </div>
 </div>

 <!-- YouTube Channel URL -->
 <div>
 <label class="label">YouTube Channel URL</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-red-600 font-bold">▶</span>
 <input type="url" name="youtube_url" value="{{ getSetting('youtube_url') }}" class="input py-3 pl-9 pr-4" placeholder="https://youtube.com/@shohojkena">
 </div>
 </div>

 <!-- WhatsApp Support Number with Instant Test Link -->
 <div class="md:col-span-2 bg-emerald-50/50 p-5 rounded-2xl border border-emerald-100 space-y-3">
 <div class="flex items-center justify-between">
 <div>
 <label class="label text-emerald-950 mb-0">WhatsApp Support Number (Country Code + Number)</label>
 <p class="text-[11px] text-emerald-800 mt-0.5">Must include country code without + or spaces (e.g. 8801700000000).</p>
 </div>
 <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded-lg border border-emerald-200">
 Floating Chat Widget
 </span>
 </div>

 <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
 <div class="relative flex-1">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-600 font-bold"></span>
 <input type="text" name="whatsapp_number" x-model="whatsappNum" class="input py-3 pl-10 pr-4 bg-white" placeholder="e.g. 8801739391331">
 </div>

 <template x-if="whatsappNum && whatsappNum.trim().length > 5">
 <a :href="'https://wa.me/' + whatsappNum.trim()" target="_blank" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs shrink-0">
 <span>Test Chat Link</span>
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
 </a>
 </template>
 </div>
 </div>

 <!-- Messenger Live Link -->
 <div class="md:col-span-2">
 <label class="label">Messenger Live Support Link</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-blue-500 font-bold"></span>
 <input type="url" name="messenger_url" value="{{ getSetting('messenger_url') }}" class="input py-3 pl-10 pr-4" placeholder="https://m.me/shohojkena">
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Direct Facebook Messenger link for instant customer queries.</p>
 </div>
 </div>
 </div>

 <!-- TAB 5: SEO & TRACKING INTEGRATIONS -->
 <div x-show="activeTab === 'tracking'" x-cloak class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-6 lg:p-8 space-y-6 animate-fade-in-up">
 <div class="flex items-center gap-3 border-b border-stone-100 pb-5">
 <div class="p-2.5 rounded-xl bg-purple-50 text-purple-600 border border-purple-100 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/>
 </svg>
 </div>
 <div>
 <h2 class="text-lg font-bold text-stone-900">SEO & Analytics Tracking</h2>
 <p class="text-xs text-stone-400 mt-0.5">Integrate Google Analytics 4, Meta Pixel datasets, Search Console keys, and custom head code scripts.</p>
 </div>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
 <!-- Search Console Verification Key -->
 <div class="md:col-span-2">
 <label class="label">Google Search Console Verification Meta Key</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400 font-bold"></span>
 <input type="text" name="google_site_verification" value="{{ getSetting('google_site_verification') }}" class="input py-3 pl-10 pr-4" placeholder="e.g. google1234567890abcdef">
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Verifies site ownership in Search Console to monitor page indexing and organic search rankings.</p>
 </div>

 <!-- Google Analytics 4 Measurement ID -->
 <div class="md:col-span-2">
 <label class="label">Google Analytics 4 Measurement ID (G-XXXXXXXXXX)</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-amber-500 font-bold"></span>
 <input type="text" name="google_analytics_id" value="{{ getSetting('google_analytics_id') }}" class="input py-3 pl-10 pr-4 font-mono text-sm" placeholder="e.g. G-ABC123XYZ9">
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Automatically injects official Google Tag Manager (gtag.js) across all frontend pages.</p>
 </div>

 <!-- Facebook Pixel Dataset ID -->
 <div class="md:col-span-2">
 <label class="label">Facebook Meta Pixel Dataset ID</label>
 <div class="relative">
 <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-blue-600 font-bold"></span>
 <input type="text" name="facebook_pixel_id" value="{{ getSetting('facebook_pixel_id') }}" class="input py-3 pl-10 pr-4 font-mono text-sm" placeholder="e.g. 123456789012345">
 </div>
 <p class="text-[11px] text-stone-400 mt-1">Tracks PageView, ViewContent, AddToCart, and Purchase conversions for Meta Ads.</p>
 </div>

 <!-- Custom Head Tags Code Editor -->
 <div class="md:col-span-2 space-y-2 border-t border-stone-100 pt-5">
 <div class="flex items-center justify-between">
 <div>
 <label class="label mb-0">Custom Head Scripts & Meta Tags</label>
 <p class="text-[11px] text-stone-400">Injected right before the closing <code>&lt;/head&gt;</code> tag on every page.</p>
 </div>
 <span class="text-[10px] bg-stone-900 text-stone-300 font-mono px-2 py-0.5 rounded border border-stone-800">HTML / JS / CSS</span>
 </div>

 <div class="relative rounded-2xl overflow-hidden border border-stone-800 bg-stone-950">
 <div class="bg-stone-900 px-4 py-2 flex items-center justify-between border-b border-stone-800 text-xs text-stone-400 font-mono">
 <div class="flex items-center gap-1.5">
 <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
 <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
 <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
 <span class="ml-2 text-stone-300 font-bold">&lt;head&gt; Code Injection</span>
 </div>
 <button type="button" @click="copyToClipboard($refs.headTagsInput.value)" class="hover:text-white transition-colors flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.75v-6.75"/></svg>
 <span>Copy Code</span>
 </button>
 </div>
 <textarea x-ref="headTagsInput" name="custom_head_tags" rows="5" class="w-full p-4 font-mono text-xs bg-stone-950 text-emerald-400 placeholder:text-stone-700 border-0 focus:ring-0 focus:outline-none resize-y" placeholder="<meta name='google-site-verification' content='...'>&#10;<script>&#10; // Custom tracking code&#10;</script>">{{ getSetting('custom_head_tags') }}</textarea>
 </div>
 </div>
 </div>
 </div>

 <!-- Footer Action Bar -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-5 flex items-center gap-3 text-xs text-stone-500">
 <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 <span>Changes take effect immediately across all storefront pages upon saving via top bar or Ctrl+S.</span>
 </div>

 </main>
 </div>
 </form>

 <!-- Floating Unsaved Changes Toast Bar -->
 <div x-show="isDirty" x-cloak 
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 translate-y-10"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 translate-y-10"
 class="fixed bottom-6 right-6 z-50 bg-stone-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-stone-800 flex items-center gap-4">
 <div class="flex items-center gap-2.5">
 <span class="relative flex h-3 w-3">
 <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
 <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
 </span>
 <span class="text-xs font-bold text-stone-200">You have unsaved changes!</span>
 </div>
 <button type="button" @click="submitForm()" :disabled="isSubmitting" class="px-4 py-2 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-xs font-extrabold transition-all active:scale-95 cursor-pointer disabled:opacity-50">
 <span x-text="isSubmitting ? 'Saving...' : 'Save Now'">Save Now</span>
 </button>
 </div>

 <!-- Copy Toast -->
 <div x-show="copyToast" x-cloak 
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 translate-y-4"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 translate-y-4"
 class="fixed bottom-6 left-6 z-50 bg-emerald-600 text-white px-4 py-2.5 rounded-xl shadow-xl text-xs font-bold flex items-center gap-2">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
 <span>Copied to clipboard!</span>
 </div>
</div>
@endsection
