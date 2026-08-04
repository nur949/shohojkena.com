@extends('layouts.app')

@section('title', 'Account Settings — ShohojKena')

@section('content')
<style>
 [x-cloak] { display: none !important; }
 .toggle-checkbox:checked {
 right: 0;
 background-color: #be123c;
 }
 .toggle-checkbox:checked + .toggle-label {
 background-color: #ffe4e6;
 }
</style>

<div class="container-app py-8" x-data="settingsManager()" x-cloak>
 <!-- Header -->
 <div class="mb-6">
 <h1 class="text-2xl md:text-3xl font-bold font-display text-stone-900">Account Settings</h1>
 <p class="text-xs text-stone-400 mt-1">Manage your notifications, security, preferences, and privacy settings.</p>
 </div>

 <!-- Toast Notification -->
 <div x-show="toast.show" 
 x-transition:enter="transition ease-out duration-300 transform"
 x-transition:enter-start="opacity-0 translate-y-2"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-200 transform"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 translate-y-2"
 class="fixed bottom-6 right-6 z-50 bg-stone-900 text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 border border-stone-700">
 <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></div>
 <span class="text-sm font-medium" x-text="toast.message"></span>
 </div>

 <div class="grid lg:grid-cols-[240px_1fr] gap-8">
 @include('customer.account._nav', ['active' => 'settings'])

 <div class="space-y-6 max-w-3xl">
 <!-- Flash Message from session if any -->
 @if(session('success'))
 <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl flex items-center gap-2">
 <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
 <span>{{ session('success') }}</span>
 </div>
 @endif

 <form @submit.prevent="saveSettings()">
 @csrf
 <!-- 1. Notification Preferences -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 md:p-8 mb-6">
 <h3 class="text-xs font-black text-stone-400 uppercase tracking-widest mb-5 flex items-center gap-2">
 <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
 </svg>
 Notification Preferences
 </h3>

 <div class="space-y-5 divide-y divide-stone-100">
 <!-- Email Order Updates -->
 <div class="flex items-center justify-between pt-3 first:pt-0">
 <div>
 <h4 class="text-sm font-semibold text-stone-800">Email Order Updates</h4>
 <p class="text-xs text-stone-400 mt-0.5">Receive order receipts, shipping tracking, and confirmation notifications via email.</p>
 </div>
 <label class="relative inline-flex items-center cursor-pointer">
 <input type="checkbox" x-model="form.email_order_updates" class="sr-only peer">
 <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-700"></div>
 </label>
 </div>

 <!-- SMS Notifications -->
 <div class="flex items-center justify-between pt-4">
 <div>
 <h4 class="text-sm font-semibold text-stone-800">SMS Notifications</h4>
 <p class="text-xs text-stone-400 mt-0.5">Receive quick SMS alerts at the time of delivery.</p>
 </div>
 <label class="relative inline-flex items-center cursor-pointer">
 <input type="checkbox" x-model="form.sms_order_updates" class="sr-only peer">
 <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-700"></div>
 </label>
 </div>

 <!-- Promotional Offers -->
 <div class="flex items-center justify-between pt-4">
 <div>
 <h4 class="text-sm font-semibold text-stone-800">Promotion & Discount Alerts</h4>
 <p class="text-xs text-stone-400 mt-0.5">Get news on special offers, coupon codes, and discounts first.</p>
 </div>
 <label class="relative inline-flex items-center cursor-pointer">
 <input type="checkbox" x-model="form.promotional_emails" class="sr-only peer">
 <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-700"></div>
 </label>
 </div>

 <!-- Newsletter -->
 <div class="flex items-center justify-between pt-4">
 <div>
 <h4 class="text-sm font-semibold text-stone-800">Weekly Newsletter</h4>
 <p class="text-xs text-stone-400 mt-0.5">Get updates on weekly new products and special announcements.</p>
 </div>
 <label class="relative inline-flex items-center cursor-pointer">
 <input type="checkbox" x-model="form.newsletter" class="sr-only peer">
 <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-700"></div>
 </label>
 </div>
 </div>
 </div>

 <!-- 2. Security & Privacy -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 md:p-8 mb-6">
 <h3 class="text-xs font-black text-stone-400 uppercase tracking-widest mb-5 flex items-center gap-2">
 <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 Privacy & Security Settings
 </h3>

 <div class="space-y-5 divide-y divide-stone-100">
 <!-- Security Alerts -->
 <div class="flex items-center justify-between pt-3 first:pt-0">
 <div>
 <h4 class="text-sm font-semibold text-stone-800">Security & Login Alerts</h4>
 <p class="text-xs text-stone-400 mt-0.5">Receive email alerts when logging in from a new device.</p>
 </div>
 <label class="relative inline-flex items-center cursor-pointer">
 <input type="checkbox" x-model="form.security_alerts" class="sr-only peer">
 <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-700"></div>
 </label>
 </div>

 <!-- Public Profile -->
 <div class="flex items-center justify-between pt-4">
 <div>
 <h4 class="text-sm font-semibold text-stone-800">Public Profile Picture & Name</h4>
 <p class="text-xs text-stone-400 mt-0.5">Allow displaying your picture in product reviews.</p>
 </div>
 <label class="relative inline-flex items-center cursor-pointer">
 <input type="checkbox" x-model="form.public_profile" class="sr-only peer">
 <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-700"></div>
 </label>
 </div>
 </div>
 </div>

 <!-- 3. Preferences & Regional -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 md:p-8 mb-6">
 <h3 class="text-xs font-black text-stone-400 uppercase tracking-widest mb-5 flex items-center gap-2">
 <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V7a2 2 0 00-2-2h-1.5a2 2 0 01-2-2V3.055M11 20.945V19a2 2 0 012-2h1a2 2 0 002-2v-1.5a2.5 2.5 0 012.5-2.5h.5"/>
 </svg>
 Language & Region Preferences
 </h3>

 <div class="grid sm:grid-cols-2 gap-6">
 <!-- Preferred Currency -->
 <div>
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Currency Preference</label>
 <select x-model="form.preferred_currency" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25">
 <option value="BDT">BDT (Tk ) — Bangladeshi Taka</option>
 <option value="USD">USD ($) — US Dollar</option>
 <option value="EUR">EUR (€) — Euro</option>
 </select>
 </div>

 <!-- Preferred Language -->
 <div>
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Preferred Language</label>
 <select x-model="form.preferred_language" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25">
 <option value="bn">Bengali</option>
 <option value="en">English</option>
 </select>
 </div>

 <!-- Interface Theme -->
 <div>
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Website Theme</label>
 <select x-model="form.theme" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25">
 <option value="light">Light Mode (Light Mode)</option>
 <option value="dark">Dark Mode (Dark Mode)</option>
 <option value="system">System Default</option>
 </select>
 </div>
 </div>
 </div>

 <!-- Submit Button Bar -->
 <div class="flex items-center justify-between bg-stone-50 rounded-2xl p-4 border border-stone-200/60 mb-8">
 <span class="text-xs text-stone-500 font-medium">Changes will take effect immediately upon saving.</span>
 <button type="submit" 
 :disabled="saving"
 class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-bold text-white shadow-md shadow-rose-200 transition-all hover:bg-rose-800 disabled:opacity-50"
 style="background-color: #be123c;">
 <svg x-show="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 <span x-text="saving ? 'Saving...' : 'Save Settings'"></span>
 </button>
 </div>
 </form>

 <!-- 4. Danger Zone -->
 <div class="bg-rose-50/50 rounded-2xl border border-rose-200/60 p-6 md:p-8">
 <h3 class="text-xs font-black text-rose-700 uppercase tracking-widest mb-4 flex items-center gap-2">
 <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
 </svg>
 Account Actions & Information
 </h3>
 <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
 <div>
 <h4 class="text-sm font-semibold text-stone-800">Account Summary & Data Export</h4>
 <p class="text-xs text-stone-500 mt-0.5">Download a copy of your profile and order information.</p>
 </div>
 <button type="button" @click="exportData()" class="px-4 py-2 bg-white text-stone-700 font-semibold text-xs rounded-xl border border-stone-200 hover:bg-stone-50 transition-colors shadow-sm shrink-0">
 Export Account Data
 </button>
 </div>
 </div>
 </div>
 </div>
</div>

<script>
function settingsManager() {
 return {
 saving: false,
 form: {
 email_order_updates: {{ json_encode($settings['email_order_updates']) }},
 sms_order_updates: {{ json_encode($settings['sms_order_updates']) }},
 promotional_emails: {{ json_encode($settings['promotional_emails']) }},
 newsletter: {{ json_encode($settings['newsletter']) }},
 security_alerts: {{ json_encode($settings['security_alerts']) }},
 public_profile: {{ json_encode($settings['public_profile']) }},
 preferred_currency: '{{ $settings['preferred_currency'] }}',
 preferred_language: '{{ $settings['preferred_language'] }}',
 theme: '{{ $settings['theme'] }}',
 },
 toast: {
 show: false,
 message: ''
 },
 showToast(msg) {
 this.toast.message = msg;
 this.toast.show = true;
 setTimeout(() => { this.toast.show = false; }, 3500);
 },
 async saveSettings() {
 this.saving = true;
 try {
 const response = await fetch('{{ route('account.settings.update') }}', {
 method: 'PUT',
 headers: {
 'Content-Type': 'application/json',
 'Accept': 'application/json',
 'X-CSRF-TOKEN': '{{ csrf_token() }}'
 },
 body: JSON.stringify(this.form)
 });
 const data = await response.json();
 if (data.success) {
 this.showToast(data.message || 'Settings saved successfully!');
 } else {
 this.showToast('Failed to save settings. Please try again.');
 }
 } catch (err) {
 console.error(err);
 this.showToast('An error occurred while saving settings.');
 } finally {
 this.saving = false;
 }
 },
 exportData() {
 alert('Account data request submitted. A download link will be provided once ready.');
 }
 }
}
</script>
@endsection
