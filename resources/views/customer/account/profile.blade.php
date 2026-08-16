@extends('layouts.app')

@section('title', 'My Profile — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<div class="container-app py-6 sm:py-8" x-data="profileEditor()" x-cloak>
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold font-display text-stone-900 tracking-tight">Account Profile</h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-1">Manage your personal information, contact details, and default delivery address.</p>
    </div>

    <div class="grid lg:grid-cols-[240px_1fr] gap-6 lg:gap-8">
        <!-- Sidebar Navigation -->
        @include('customer.account._nav', ['active' => 'profile'])

        <!-- Profile Details Card -->
        <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-8 relative">
            
            <!-- Unsaved Changes Banner -->
            <div x-show="hasChanges" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mb-6 p-3.5 sm:p-4 bg-amber-50 border border-amber-200/80 text-amber-800 text-xs rounded-2xl flex items-center justify-between gap-2 shadow-2xs">
                <div class="flex items-center gap-2 min-w-0">
                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                    <span class="font-bold truncate">You have unsaved changes.</span>
                </div>
                <button type="button" @click="resetForm()" class="text-amber-800 hover:text-amber-950 bg-white hover:bg-amber-100/50 border border-amber-300 px-3 py-1 rounded-xl text-xs font-bold transition-all shrink-0">
                    Reset
                </button>
            </div>

            <form @submit.prevent="submitForm()">
                <!-- User Avatar & Identity Header -->
                <div class="flex flex-col sm:flex-row items-center gap-5 pb-6 border-b border-stone-100 mb-6 text-center sm:text-left">
                    <div class="relative shrink-0 group">
                        <!-- Avatar Container -->
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden border-2 border-stone-200 shadow-sm relative bg-stone-100">
                            <img :src="previewAvatarUrl || user.avatar_url" alt="{{ $user->name }}" class="w-full h-full object-cover transition-all duration-200" :class="{'blur-[2px] opacity-70': uploadingAvatar}">
                            
                            <!-- Loading Spinner -->
                            <div x-show="uploadingAvatar" class="absolute inset-0 flex items-center justify-center bg-black/40">
                                <svg class="animate-spin h-6 w-6 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>

                            <!-- Hover Overlay -->
                            <label for="avatar_file" class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center text-white text-[10px] font-bold cursor-pointer transition-opacity">
                                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Change</span>
                            </label>
                        </div>
                        <input type="file" id="avatar_file" class="hidden" accept="image/jpeg,image/png,image/webp,image/jpg" @change="uploadAvatar($event)" :disabled="uploadingAvatar">
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <h2 class="font-bold text-lg sm:text-xl text-stone-900 truncate" x-text="user.name"></h2>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700 uppercase">Customer</span>
                        </div>
                        <p class="text-xs text-stone-400 mt-0.5 font-mono truncate" x-text="user.email"></p>
                        
                        <div class="mt-3 flex flex-wrap gap-2 justify-center sm:justify-start items-center">
                            <label for="avatar_file" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700 text-xs font-bold transition-all cursor-pointer shadow-2xs select-none" :class="{'opacity-60 pointer-events-none': uploadingAvatar}">
                                <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                                <span>Upload Photo</span>
                            </label>
                            <span class="text-[11px] text-stone-400">JPG, PNG, WebP • Max 2MB</span>
                        </div>
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="space-y-6">
                    <!-- Section: Personal Information -->
                    <div>
                        <h3 class="text-xs font-extrabold text-rose-600 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            Personal Details
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Full Name -->
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="user.name" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" :class="{'border-rose-400 focus:border-rose-500': errors.name}" required>
                                <template x-if="errors.name">
                                    <p class="text-rose-600 text-xs font-medium mt-1" x-text="errors.name[0]"></p>
                                </template>
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">Phone Number</label>
                                <input type="tel" x-model="user.phone" placeholder="e.g. 017XXXXXXXX" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" :class="{'border-rose-400 focus:border-rose-500': errors.phone}">
                                <template x-if="errors.phone">
                                    <p class="text-rose-600 text-xs font-medium mt-1" x-text="errors.phone[0]"></p>
                                </template>
                            </div>

                            <!-- Email (Readonly) -->
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-stone-400 mb-1.5">Email Address (Primary Login)</label>
                                <input type="email" :value="user.email" disabled class="w-full px-4 py-2.5 rounded-xl border border-stone-200/60 bg-stone-50 text-xs sm:text-sm text-stone-400 cursor-not-allowed">
                            </div>
                        </div>
                    </div>

                    <!-- Section: Default Shipping Address -->
                    <div class="pt-6 border-t border-stone-100">
                        <h3 class="text-xs font-extrabold text-rose-600 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Default Delivery Address
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- City -->
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">City / District</label>
                                <input type="text" x-model="user.city" placeholder="e.g. Dhaka" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" :class="{'border-rose-400 focus:border-rose-500': errors.city}">
                                <template x-if="errors.city">
                                    <p class="text-rose-600 text-xs font-medium mt-1" x-text="errors.city[0]"></p>
                                </template>
                            </div>

                            <!-- Postcode -->
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">Postcode / Zip</label>
                                <input type="text" x-model="user.postcode" placeholder="e.g. 1212" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" :class="{'border-rose-400 focus:border-rose-500': errors.postcode}">
                                <template x-if="errors.postcode">
                                    <p class="text-rose-600 text-xs font-medium mt-1" x-text="errors.postcode[0]"></p>
                                </template>
                            </div>

                            <!-- Full Address -->
                            <div class="sm:col-span-3">
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">Street Address & House / Flat Details</label>
                                <textarea x-model="user.address" rows="3" placeholder="House number, building name, road number, area..." class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all" :class="{'border-rose-400 focus:border-rose-500': errors.address}"></textarea>
                                <template x-if="errors.address">
                                    <p class="text-rose-600 text-xs font-medium mt-1" x-text="errors.address[0]"></p>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit / Action Footer -->
                <div class="border-t border-stone-100 pt-6 mt-8 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                    <div>
                        <span x-show="hasChanges" class="inline-flex items-center gap-1.5 text-xs text-amber-700 font-bold bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                            Unsaved edits detected
                        </span>
                    </div>

                    <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
                        <button type="button" 
                                x-show="hasChanges" 
                                @click="resetForm()" 
                                class="px-5 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold transition-all w-full sm:w-auto">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-7 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-rose-200/50 transition-all flex items-center justify-center gap-2 w-full sm:w-auto disabled:opacity-50 cursor-pointer"
                                :disabled="submitting || !hasChanges">
                            <svg x-show="submitting" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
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
        previewAvatarUrl: null,
        initialUser: {},
        errors: {},
        submitting: false,
        uploadingAvatar: false,

        init() {
            this.initialUser = { ...this.user };
        },

        get hasChanges() {
            return (
                this.user.name !== this.initialUser.name ||
                this.user.phone !== this.initialUser.phone ||
                this.user.city !== this.initialUser.city ||
                this.user.postcode !== this.initialUser.postcode ||
                this.user.address !== this.initialUser.address
            );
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

            if (file.size > 2 * 1024 * 1024) {
                if (typeof window.flash === 'function') window.flash('Image size cannot exceed 2MB', 'error');
                else alert('Image size cannot exceed 2MB');
                return;
            }

            // Quick instant client preview
            this.previewAvatarUrl = URL.createObjectURL(file);

            const formData = new FormData();
            formData.append('avatar', file);
            formData.append('_method', 'PUT');

            this.uploadingAvatar = true;

            try {
                const response = await fetch('{{ route('account.profile.update') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    const freshUrl = data.user.profile_photo_url || data.user.avatar_url;
                    this.user.avatar_url = freshUrl;
                    this.initialUser.avatar_url = freshUrl;
                    this.previewAvatarUrl = null;
                    if (typeof window.flash === 'function') window.flash(data.message || 'Profile photo updated!', 'success');

                    // Sync headers
                    document.querySelectorAll('.header-user-avatar').forEach(img => {
                        img.src = freshUrl;
                    });
                } else {
                    this.previewAvatarUrl = null;
                    if (typeof window.flash === 'function') window.flash(data.message || 'Failed to upload photo', 'error');
                }
            } catch (error) {
                console.error('Avatar upload error:', error);
                this.previewAvatarUrl = null;
                if (typeof window.flash === 'function') window.flash('Error uploading avatar image.', 'error');
            } finally {
                this.uploadingAvatar = false;
            }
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
                    if (typeof window.flash === 'function') window.flash(data.message || 'Profile updated successfully!', 'success');
                    this.initialUser = { ...this.user };

                    document.querySelectorAll('.header-user-name, .nav-user-name').forEach(el => {
                        el.textContent = this.user.name;
                    });
                } else if (response.status === 422) {
                    this.errors = data.errors || {};
                    if (typeof window.flash === 'function') window.flash('Please check the form inputs.', 'error');
                } else {
                    if (typeof window.flash === 'function') window.flash(data.message || 'Update failed.', 'error');
                }
            } catch (error) {
                console.error('Profile update error:', error);
                if (typeof window.flash === 'function') window.flash('An error occurred. Please try again.', 'error');
            } finally {
                this.submitting = false;
            }
        }
    }));
});
</script>
@endsection
