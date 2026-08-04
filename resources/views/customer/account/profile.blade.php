@extends('layouts.app')

@section('title', 'My Profile — ShohojKena')

@section('content')
<style>
 [x-cloak] { display: none !important; }
</style>

<div class="container-app py-8" x-data="profileEditor()" x-cloak>
 <div class="mb-6">
 <h1 class="text-2xl md:text-3xl font-bold font-display text-stone-900">Account Settings</h1>
 <p class="text-xs text-stone-400 mt-1">Manage your personal information and delivery address.</p>
 </div>

 <div class="grid lg:grid-cols-[240px_1fr] gap-8">
 <!-- Sidebar Navigation -->
 @include('customer.account._nav', ['active' => 'profile'])

 <!-- Profile Details Card -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 md:p-8 relative overflow-hidden">
 
 <!-- Unsaved Changes Top Banner -->
 <div x-show="hasChanges" 
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 -translate-y-4"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 -translate-y-4"
 class="mb-6 p-4 bg-amber-50 border border-amber-100 text-amber-800 text-xs font-bold rounded-xl flex items-center justify-between shadow-sm" 
 style="display: none;">
 <div class="flex items-center gap-2">
 <svg class="w-4.5 h-4.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
 </svg>
 <span>You have unsaved changes in your profile.</span>
 </div>
 <button type="button" @click="resetForm()" class="text-amber-700 hover:text-amber-900 border border-amber-250 bg-white hover:bg-amber-100/50 px-3 py-1.5 rounded-xl transition-all text-xs font-extrabold shadow-sm">
 Cancel
 </button>
 </div>

 <form @submit.prevent="submitForm()">
 <!-- User Profile Header Banner -->
 <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-stone-100 mb-6">
 <div class="relative shrink-0 group">
 <!-- Avatar Container -->
 <div class="w-24 h-24 rounded-full overflow-hidden border border-stone-200 shadow-sm relative bg-stone-50">
 <!-- Image Display -->
 <img :src="user.avatar_url" alt="{{ $user->name }}" class="w-full h-full object-cover transition-all duration-300" :class="{'blur-[2px] opacity-70': uploadingAvatar}">
 
 <!-- Uploading Loading Spinner -->
 <div x-show="uploadingAvatar" x-transition class="absolute inset-0 flex items-center justify-center bg-stone-900/30" style="display: none;">
 <svg class="animate-spin h-6 w-6 text-white" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 </div>
 
 <!-- Hover Overlay to edit avatar -->
 <label for="avatar" class="absolute inset-0 bg-stone-900/40 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center text-white text-[9px] font-black tracking-wider cursor-pointer transition-all duration-200 select-none">
 <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/>
 <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/>
 </svg>
 Change Photo
 </label>
 </div>
 <input type="file" id="avatar" class="hidden" accept="image/*" @change="uploadAvatar($event)" :disabled="uploadingAvatar">
 </div>
 <div class="text-center sm:text-left flex-1">
 <div>
 <p class="font-bold text-xl text-stone-900 leading-tight" x-text="user.name"></p>
 <p class="text-xs text-stone-400 mt-1 font-mono" x-text="user.email"></p>
 </div>
 <div class="mt-3 flex flex-wrap gap-2 justify-center sm:justify-start items-center">
 <label for="avatar" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-200 bg-white text-stone-750 text-xs font-bold shadow-sm hover:bg-stone-50 hover:border-stone-300 transition-all cursor-pointer select-none" :class="{'opacity-60 cursor-not-allowed': uploadingAvatar}">
 <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
 </svg>
 Upload Photo
 </label>
 <span class="text-[10px] text-stone-450">JPG, PNG, GIF, or WebP. Max 2MB.</span>
 </div>
 </div>
 </div>

 <!-- Form Inputs -->
 <div class="space-y-6">
 <!-- Section 1: Personal Details -->
 <div>
 <h3 class="text-xs font-black text-stone-400 uppercase tracking-widest mb-4 flex items-center gap-2">
 <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0zM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
 </svg>
 Personal Details
 </h3>
 <div class="grid sm:grid-cols-2 gap-4">
 <div>
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Your Full Name *</label>
 <input type="text" x-model="user.name" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.name}" required>
 <template x-if="errors.name">
 <p class="text-rose-600 text-xs font-semibold mt-1.5 flex items-center gap-1">
 <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 <span x-text="errors.name[0]"></span>
 </p>
 </template>
 </div>
 <div>
 <label class="label text-stone-400 font-bold text-xs mb-1.5">Email Address (Primary)</label>
 <input type="email" :value="user.email" class="input rounded-xl bg-stone-50 border-stone-200/60 text-stone-450 cursor-not-allowed" disabled>
 </div>
 <div>
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Phone Number</label>
 <input type="text" x-model="user.phone" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.phone}" placeholder="e.g. 017XXXXXXXX">
 <template x-if="errors.phone">
 <p class="text-rose-600 text-xs font-semibold mt-1.5 flex items-center gap-1">
 <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 <span x-text="errors.phone[0]"></span>
 </p>
 </template>
 </div>
 </div>
 </div>

 <!-- Section 2: Default Shipping Destination -->
 <div class="border-t border-stone-100 pt-6">
 <h3 class="text-xs font-black text-stone-400 uppercase tracking-widest mb-4 flex items-center gap-2">
 <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125a1.125 1.125 0 0 0 1.125-1.125V9.75M3.75 14.25h16.5M5.25 14.25v-9a1.5 1.5 0 0 1 1.5-1.5h10.5a1.5 1.5 0 0 1 1.5 1.5v9m-13.5 0h10.5m-9-9h7.5m-7.5 3h7.5M8.25 9.75h3"/>
 </svg>
 Default Delivery Address
 </h3>
 <div class="grid sm:grid-cols-3 gap-4">
 <div class="sm:col-span-2">
 <label class="label text-stone-500 font-bold text-xs mb-1.5">City / Area</label>
 <input type="text" x-model="user.city" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.city}" placeholder="e.g. Dhaka">
 <template x-if="errors.city">
 <p class="text-rose-600 text-xs font-semibold mt-1.5 flex items-center gap-1">
 <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 <span x-text="errors.city[0]"></span>
 </p>
 </template>
 </div>
 <div>
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Postcode</label>
 <input type="text" x-model="user.postcode" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.postcode}" placeholder="e.g. 1212">
 <template x-if="errors.postcode">
 <p class="text-rose-600 text-xs font-semibold mt-1.5 flex items-center gap-1">
 <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 <span x-text="errors.postcode[0]"></span>
 </p>
 </template>
 </div>
 <div class="sm:col-span-3">
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Full Address</label>
 <textarea x-model="user.address" rows="3" class="input rounded-xl border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.address}" placeholder="Flat or house number, road number, area, etc."></textarea>
 <template x-if="errors.address">
 <p class="text-rose-600 text-xs font-semibold mt-1.5 flex items-center gap-1">
 <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 <span x-text="errors.address[0]"></span>
 </p>
 </template>
 </div>
 </div>
 </div>
 </div>

 <!-- Submit Button Group -->
 <div class="border-t border-stone-100 pt-6 mt-8 flex flex-col sm:flex-row gap-4 items-center justify-between">
 <div>
 <span x-show="hasChanges" 
 x-transition
 class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 text-amber-700 text-xs font-bold border border-amber-100" 
 style="display: none;">
 <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
 Unsaved Changes
 </span>
 </div>
 <div class="flex items-center gap-3 w-full sm:w-auto">
 <button type="button" 
 x-show="hasChanges" 
 @click="resetForm()" 
 class="btn-outline px-6 py-2.5 rounded-xl text-sm font-bold tracking-wide transition-all border-stone-200 hover:bg-stone-50 flex-1 sm:flex-initial" 
 style="display: none;">
 Cancelled
 </button>
 <button type="submit" 
 class="btn-primary px-8 py-2.5 rounded-xl text-sm font-bold tracking-wide transition-all shadow-sm hover:shadow flex items-center justify-center gap-2 flex-1 sm:flex-initial"
 :disabled="submitting || !hasChanges"
 :class="{'opacity-50 cursor-not-allowed': submitting || !hasChanges}">
 <svg x-show="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 <span x-text="submitting ? 'Saving...' : 'Save Changes'"></span>
 </button>
 </div>
 </div>

 </form>
 </div>
 </div>
</div>

<script>
 document.addEventListener('alpine:init', () => {
 Alpine.data('profileEditor', () => ({
 user: {
 name: @json($user->name),
 email: @json($user->email),
 phone: @json($user->phone ?? ''),
 city: @json($user->city ?? ''),
 postcode: @json($user->postcode ?? ''),
 address: @json($user->address ?? ''),
 avatar_url: @json($user->profile_photo_url)
 },
 initialUser: {},
 errors: {},
 submitting: false,
 uploadingAvatar: false,

 init() {
 // Save a deep copy of initial user details for unsaved changes detection
 this.initialUser = { ...this.user };
 },

 get hasChanges() {
 return this.user.name !== this.initialUser.name ||
 this.user.phone !== this.initialUser.phone ||
 this.user.city !== this.initialUser.city ||
 this.user.postcode !== this.initialUser.postcode ||
 this.user.address !== this.initialUser.address;
 },

 resetForm() {
 this.user.name = this.initialUser.name;
 this.user.phone = this.initialUser.phone;
 this.user.city = this.initialUser.city;
 this.user.postcode = this.initialUser.postcode;
 this.user.address = this.initialUser.address;
 this.errors = {};
 },

 async uploadAvatar(event) {
 const file = event.target.files[0];
 if (!file) return;

 // Validate image size (e.g. max 2MB)
 if (file.size > 2 * 1024 * 1024) {
 window.flash('Image size cannot exceed 2MB', 'error');
 return;
 }

 const formData = new FormData();
 formData.append('avatar', file);
 formData.append('_method', 'PUT');

 this.uploadingAvatar = true;

 try {
 const response = await fetch('{{ route('account.profile.update') }}', {
 method: 'POST', // Use POST with _method=PUT to support file uploads
 headers: {
 'X-CSRF-TOKEN': '{{ csrf_token() }}',
 'Accept': 'application/json'
 },
 body: formData
 });

 const data = await response.json();

 if (response.ok && data.success) {
 this.user.avatar_url = data.user.avatar_url;
 this.initialUser.avatar_url = data.user.avatar_url;
 window.flash(data.message, 'success');
 
 // Dynamically update other avatars on the page
 this.syncAvatars(data.user.avatar_url);
 } else {
 window.flash(data.message || 'Failed to upload photo', 'error');
 }
 } catch (error) {
 console.error('Avatar upload error:', error);
 window.flash('An error occurred while uploading the image.', 'error');
 } finally {
 this.uploadingAvatar = false;
 }
 },

 syncAvatars(url) {
 // Update desktop header avatar image
 const headerAvatars = document.querySelectorAll('.header-user-avatar');
 headerAvatars.forEach(img => {
 img.src = url;
 });

 // Replace desktop header avatar placeholder if it exists
 const placeholders = document.querySelectorAll('.header-user-avatar-placeholder');
 placeholders.forEach(div => {
 const img = document.createElement('img');
 img.src = url;
 img.alt = this.user.name;
 img.className = 'header-user-avatar w-8 h-8 rounded-full object-cover border border-stone-200';
 div.replaceWith(img);
 });
 },

 async submitForm() {
 this.submitting = true;
 this.errors = {};

 try {
 const response = await fetch('{{ route('account.profile.update') }}', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': '{{ csrf_token() }}',
 'Accept': 'application/json'
 },
 body: JSON.stringify({
 _method: 'PUT',
 name: this.user.name,
 phone: this.user.phone,
 city: this.user.city,
 postcode: this.user.postcode,
 address: this.user.address
 })
 });

 const data = await response.json();

 if (response.ok && data.success) {
 window.flash(data.message, 'success');
 
 // Sync initialUser copy
 this.initialUser = { ...this.user };

 // Sync names across header and sidebar nav
 const nameElements = document.querySelectorAll('.header-user-name, .nav-user-name');
 nameElements.forEach(el => {
 el.textContent = this.user.name;
 });
 } else if (response.status === 422) {
 this.errors = data.errors || {};
 window.flash('Invalid inputs. Please check the fields.', 'error');
 } else {
 window.flash(data.message || 'An error occurred while updating profile.', 'error');
 }
 } catch (error) {
 console.error('Profile update error:', error);
 window.flash('An error occurred. Please try again.', 'error');
 } finally {
 this.submitting = false;
 }
 }
 }));
 });
</script>
@endsection
