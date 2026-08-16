@extends('layouts.app')

@section('title', 'Change Password — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<div class="container-app py-6 sm:py-8" x-data="passwordUpdater()" x-cloak>
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold font-display text-stone-900 tracking-tight">Security & Password</h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-1">Change your account password regularly to protect your account and personal details.</p>
    </div>

    <div class="grid lg:grid-cols-[240px_1fr] gap-6 lg:gap-8">
        <!-- Navigation -->
        @include('customer.account._nav', ['active' => 'password'])

        <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-8 max-w-2xl">
            <h2 class="text-xs font-extrabold text-rose-600 uppercase tracking-wider mb-6 flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                <span>Update Password</span>
            </h2>

            <form @submit.prevent="submitPassword()" class="space-y-5">
                <!-- Current Password -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">Current Password <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="showCurrent ? 'text' : 'password'" 
                               x-model="form.current_password" 
                               placeholder="Enter your current password" 
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 pr-11 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" 
                               :class="{'border-rose-400 focus:border-rose-500': errors.current_password}" 
                               required>
                        <button type="button" @click="showCurrent = !showCurrent" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 transition-colors p-1" tabindex="-1">
                            <svg x-show="!showCurrent" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg x-show="showCurrent" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                    <template x-if="errors.current_password">
                        <p class="text-rose-600 text-xs font-medium mt-1" x-text="errors.current_password[0]"></p>
                    </template>
                </div>

                <!-- New Password -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">New Password <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="showNew ? 'text' : 'password'" 
                               x-model="form.password" 
                               placeholder="Minimum 8 characters" 
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 pr-11 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" 
                               :class="{'border-rose-400 focus:border-rose-500': errors.password}" 
                               required minlength="8">
                        <button type="button" @click="showNew = !showNew" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 transition-colors p-1" tabindex="-1">
                            <svg x-show="!showNew" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg x-show="showNew" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                    <p class="text-[11px] text-stone-400 mt-1">Must be at least 8 characters long.</p>
                    <template x-if="errors.password">
                        <p class="text-rose-600 text-xs font-medium mt-1" x-text="errors.password[0]"></p>
                    </template>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5">Confirm New Password <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input :type="showConfirm ? 'text' : 'password'" 
                               x-model="form.password_confirmation" 
                               placeholder="Re-type your new password" 
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 pr-11 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" 
                               :class="{'border-rose-400 focus:border-rose-500': errors.password_confirmation}" 
                               required>
                        <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 transition-colors p-1" tabindex="-1">
                            <svg x-show="!showConfirm" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg x-show="showConfirm" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-stone-100 flex justify-end">
                    <button type="submit" 
                            class="px-7 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-rose-200/50 transition-all flex items-center justify-center gap-2 w-full sm:w-auto disabled:opacity-50 cursor-pointer"
                            :disabled="updating">
                        <svg x-show="updating" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="updating ? 'Updating Password...' : 'Save New Password'"></span>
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
                    if (typeof window.flash === 'function') window.flash(data.message || 'Password changed successfully!', 'success');
                    this.form.current_password = '';
                    this.form.password = '';
                    this.form.password_confirmation = '';
                    this.showCurrent = false;
                    this.showNew = false;
                    this.showConfirm = false;
                } else if (response.status === 422) {
                    this.errors = data.errors || {};
                    if (typeof window.flash === 'function') window.flash(this.errors.current_password ? this.errors.current_password[0] : 'Please check the entered password fields.', 'error');
                } else {
                    if (typeof window.flash === 'function') window.flash(data.message || 'Failed to update password.', 'error');
                }
            } catch (error) {
                console.error('Password update error:', error);
                if (typeof window.flash === 'function') window.flash('An error occurred. Please try again.', 'error');
            } finally {
                this.updating = false;
            }
        }
    }));
});
</script>
@endsection
