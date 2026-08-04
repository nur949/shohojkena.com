@extends('layouts.app')

@section('title', 'Change Password — ShohojKena')

@section('content')
<style>
 [x-cloak] { display: none !important; }
</style>

<div class="container-app py-8" x-data="passwordUpdater()" x-cloak>
 <div class="mb-6">
 <h1 class="text-2xl md:text-3xl font-bold font-display text-stone-900">Change Password</h1>
 <p class="text-xs text-stone-400 mt-1">Change your password regularly to keep your account safe.</p>
 </div>

 <div class="grid lg:grid-cols-[240px_1fr] gap-8">
 @include('customer.account._nav', ['active' => 'password'])

 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 md:p-8 max-w-xl relative overflow-hidden">
 <h3 class="text-xs font-black text-stone-400 uppercase tracking-widest mb-6 flex items-center gap-2">
 <svg class="w-4.5 h-4.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
 </svg>
 Change Password 
 </h3>

 <form @submit.prevent="submitPassword()">
 <!-- Current Password -->
 <div class="mb-5">
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Current Password *</label>
 <div class="relative">
 <input :type="showCurrent ? 'text' : 'password'" x-model="form.current_password" class="input rounded-xl pr-12 border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.current_password}" required>
 <button type="button" @click="showCurrent = !showCurrent" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 transition-colors focus:outline-none">
 <svg x-show="!showCurrent" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 <svg x-show="showCurrent" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
 </svg>
 </button>
 </div>
 <template x-if="errors.current_password">
 <p class="text-rose-650 text-xs font-semibold mt-1.5 flex items-center gap-1">
 <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 <span x-text="errors.current_password[0]"></span>
 </p>
 </template>
 </div>

 <!-- New Password -->
 <div class="mb-5">
 <label class="label text-stone-500 font-bold text-xs mb-1.5">New Password *</label>
 <div class="relative">
 <input :type="showNew ? 'text' : 'password'" x-model="form.password" class="input rounded-xl pr-12 border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.password}" required minlength="8">
 <button type="button" @click="showNew = !showNew" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 transition-colors focus:outline-none">
 <svg x-show="!showNew" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 <svg x-show="showNew" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
 </svg>
 </button>
 </div>
 <p class="text-[10px] text-stone-400 mt-1.5">Must be at least 8 characters.</p>
 <template x-if="errors.password">
 <p class="text-rose-650 text-xs font-semibold mt-1.5 flex items-center gap-1">
 <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
 <span x-text="errors.password[0]"></span>
 </p>
 </template>
 </div>

 <!-- Confirm Password -->
 <div class="mb-6">
 <label class="label text-stone-500 font-bold text-xs mb-1.5">Confirm New Password *</label>
 <div class="relative">
 <input :type="showConfirm ? 'text' : 'password'" x-model="form.password_confirmation" class="input rounded-xl pr-12 border-stone-200/80 focus:border-rose-450 focus:ring-rose-200/25" :class="{'border-rose-400 focus:border-rose-500 focus:ring-rose-200/20': errors.password_confirmation}" required>
 <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 transition-colors focus:outline-none">
 <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
 </svg>
 <svg x-show="showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
 </svg>
 </button>
 </div>
 </div>

 <div class="border-t border-stone-100 pt-6 mt-8 flex justify-end">
 <button type="submit" 
 class="btn-primary px-8 py-2.5 rounded-xl text-sm font-bold tracking-wide transition-all shadow-sm hover:shadow flex items-center gap-2 w-full sm:w-auto justify-center"
 :disabled="updating"
 :class="{'opacity-50 cursor-not-allowed': updating}">
 <svg x-show="updating" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 <span x-text="updating ? 'Changing Password...' : 'Change Password'"></span>
 </button>
 </div>
 </form>
 </div>
 </div>
</div>

<script>
 document.addEventListener('alpine:init', () => {
 Alpine.data('passwordUpdater', () => ({
 form: {
 current_password: '',
 password: '',
 password_confirmation: ''
 },
 showCurrent: false,
 showNew: false,
 showConfirm: false,
 errors: {},
 updating: false,

 async submitPassword() {
 this.updating = true;
 this.errors = {};

 try {
 const response = await fetch('{{ route('account.password.update') }}', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': '{{ csrf_token() }}',
 'Accept': 'application/json'
 },
 body: JSON.stringify({
 _method: 'PUT',
 current_password: this.form.current_password,
 password: this.form.password,
 password_confirmation: this.form.password_confirmation
 })
 });

 const data = await response.json();

 if (response.ok && data.success) {
 window.flash(data.message, 'success');
 // Reset form fields
 this.form.current_password = '';
 this.form.password = '';
 this.form.password_confirmation = '';
 this.showCurrent = false;
 this.showNew = false;
 this.showConfirm = false;
 } else if (response.status === 422) {
 this.errors = data.errors || {};
 window.flash('Change Password failed। Fields Check।', 'error');
 } else {
 window.flash(data.message || 'An error occurred.', 'error');
 }
 } catch (error) {
 console.error('Password update error:', error);
 window.flash('An error occurred. Please try again.', 'error');
 } finally {
 this.updating = false;
 }
 }
 }));
 });
</script>
@endsection
