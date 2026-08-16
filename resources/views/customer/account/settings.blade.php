@extends('layouts.app')

@section('title', 'Account Settings — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<div class="container-app py-6 sm:py-8" x-data="settingsManager()" x-cloak>
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold font-display text-stone-900 tracking-tight">Account Preferences</h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-1">Configure your email notifications, SMS alerts, regional preferences, and privacy controls.</p>
    </div>

    <div class="grid lg:grid-cols-[240px_1fr] gap-6 lg:gap-8">
        <!-- Navigation -->
        @include('customer.account._nav', ['active' => 'settings'])

        <div class="space-y-6 max-w-3xl">
            <form @submit.prevent="saveSettings()" class="space-y-6">
                <!-- 1. Notification Preferences Card -->
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-7">
                    <h2 class="text-xs font-extrabold text-rose-600 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span>Notification Preferences</span>
                    </h2>

                    <div class="space-y-4 divide-y divide-stone-100">
                        <!-- Email Order Updates -->
                        <div class="flex items-center justify-between gap-4 pt-3 first:pt-0">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-stone-800">Email Order Updates</h3>
                                <p class="text-[11px] sm:text-xs text-stone-400 mt-0.5">Order confirmations, invoices, and shipment tracking sent to your email.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" x-model="form.email_order_updates" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                            </label>
                        </div>

                        <!-- SMS Notifications -->
                        <div class="flex items-center justify-between gap-4 pt-4">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-stone-800">SMS Delivery Alerts</h3>
                                <p class="text-[11px] sm:text-xs text-stone-400 mt-0.5">Receive instantaneous SMS notifications when rider is out for delivery.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" x-model="form.sms_order_updates" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                            </label>
                        </div>

                        <!-- Promotional Offers -->
                        <div class="flex items-center justify-between gap-4 pt-4">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-stone-800">Special Discount & Coupon Alerts</h3>
                                <p class="text-[11px] sm:text-xs text-stone-400 mt-0.5">Exclusive voucher drops, seasonal beauty sales, and flash deals.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" x-model="form.promotional_emails" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                            </label>
                        </div>

                        <!-- Newsletter -->
                        <div class="flex items-center justify-between gap-4 pt-4">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-stone-800">Weekly Beauty Newsletter</h3>
                                <p class="text-[11px] sm:text-xs text-stone-400 mt-0.5">Curated skincare tips, authentic brand guides, and top collections.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" x-model="form.newsletter" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 2. Security & Privacy Card -->
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-7">
                    <h2 class="text-xs font-extrabold text-rose-600 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Security & Privacy</span>
                    </h2>

                    <div class="space-y-4 divide-y divide-stone-100">
                        <!-- Security Alerts -->
                        <div class="flex items-center justify-between gap-4 pt-3 first:pt-0">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-stone-800">New Device Login Alerts</h3>
                                <p class="text-[11px] sm:text-xs text-stone-400 mt-0.5">Receive an instant email when an unfamiliar browser or device logs into your account.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" x-model="form.security_alerts" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                            </label>
                        </div>

                        <!-- Public Profile in Reviews -->
                        <div class="flex items-center justify-between gap-4 pt-4">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-stone-800">Public Review Avatar</h3>
                                <p class="text-[11px] sm:text-xs text-stone-400 mt-0.5">Show your verified profile photo beside your product reviews.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="checkbox" x-model="form.public_profile" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 3. Regional Preferences Card -->
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-7">
                    <h2 class="text-xs font-extrabold text-rose-600 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V7a2 2 0 00-2-2h-1.5a2 2 0 01-2-2V3.055M11 20.945V19a2 2 0 012-2h1a2 2 0 002-2v-1.5a2.5 2.5 0 012.5-2.5h.5"/></svg>
                        <span>Language & Regional</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Preferred Currency -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Currency</label>
                            <select x-model="form.preferred_currency" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all">
                                <option value="BDT">BDT (৳) — Bangladeshi Taka</option>
                                <option value="USD">USD ($) — US Dollar</option>
                                <option value="EUR">EUR (€) — Euro</option>
                            </select>
                        </div>

                        <!-- Preferred Language -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Language</label>
                            <select x-model="form.preferred_language" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs sm:text-sm text-stone-800 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-all">
                                <option value="en">English</option>
                                <option value="bn">বাংলা (Bengali)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Submit Bar -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-stone-50 rounded-2xl p-4 border border-stone-200/70">
                    <span class="text-xs text-stone-500 text-center sm:text-left">Your preferences update in real-time.</span>
                    <button type="submit" 
                            class="px-7 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-rose-200/50 transition-all flex items-center justify-center gap-2 w-full sm:w-auto disabled:opacity-50 cursor-pointer"
                            :disabled="saving">
                        <svg x-show="saving" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="saving ? 'Saving Preferences...' : 'Save Settings'"></span>
                    </button>
                </div>
            </form>

            <!-- 4. Data Export & Danger Zone Card -->
            <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-7">
                <h2 class="text-xs font-extrabold text-stone-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Account Data & Backup</span>
                </h2>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-stone-800">Export Customer Profile Data</h3>
                        <p class="text-[11px] sm:text-xs text-stone-400 mt-0.5">Download a complete JSON export of your personal information and orders.</p>
                    </div>
                    <a href="{{ route('account.exportData') }}" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold text-xs rounded-xl border border-stone-200 transition-colors shadow-2xs shrink-0 w-full sm:w-auto text-center inline-flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                        <span>Download JSON</span>
                    </a>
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
            email_order_updates: {{ json_encode((bool) $settings['email_order_updates']) }},
            sms_order_updates: {{ json_encode((bool) $settings['sms_order_updates']) }},
            promotional_emails: {{ json_encode((bool) $settings['promotional_emails']) }},
            newsletter: {{ json_encode((bool) $settings['newsletter']) }},
            security_alerts: {{ json_encode((bool) $settings['security_alerts']) }},
            public_profile: {{ json_encode((bool) $settings['public_profile']) }},
            preferred_currency: '{{ $settings['preferred_currency'] }}',
            preferred_language: '{{ $settings['preferred_language'] }}',
            theme: '{{ $settings['theme'] ?? 'light' }}',
        },

        async saveSettings() {
            this.saving = true;
            try {
                const response = await fetch('{{ route('account.settings.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        _method: 'PUT',
                        email_order_updates: this.form.email_order_updates,
                        sms_order_updates: this.form.sms_order_updates,
                        promotional_emails: this.form.promotional_emails,
                        newsletter: this.form.newsletter,
                        security_alerts: this.form.security_alerts,
                        public_profile: this.form.public_profile,
                        preferred_currency: this.form.preferred_currency,
                        preferred_language: this.form.preferred_language,
                        theme: this.form.theme
                    })
                });

                const data = await response.json();
                if (response.ok && data.success) {
                    if (typeof window.flash === 'function') window.flash(data.message || 'Settings saved successfully!', 'success');
                } else {
                    if (typeof window.flash === 'function') window.flash('Failed to save settings. Please try again.', 'error');
                }
            } catch (err) {
                console.error(err);
                if (typeof window.flash === 'function') window.flash('An error occurred while saving settings.', 'error');
            } finally {
                this.saving = false;
            }
        }
    };
}
</script>
@endsection
