@extends('layouts.admin')

@section('title', 'Compose Email')
@section('page_title', 'Compose Campaign Email')

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.subscribers.index') }}" class="text-sm text-stone-500 hover:text-rose-500 flex items-center gap-1">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
 Back to Subscribers
 </a>
</div>

<div class="max-w-3xl w-full bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden p-4 sm:p-6 md:p-8">
 <form method="POST" action="{{ route('admin.subscribers.sendCampaign') }}">
 @csrf
 
 <input type="hidden" name="subscriber_ids" value="{{ $subscriberIds }}">

 <!-- Target Audience Alert -->
 <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-stone-50 border border-stone-200/80">
 <div class="flex items-center justify-between gap-4 mb-4">
 <div class="flex items-center gap-2.5">
 <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-500 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
 </div>
 <div>
 <h4 class="text-xs font-bold text-stone-700 uppercase tracking-wider">Subscribers (Database)</h4>
 <p class="text-xs text-stone-500 font-semibold">Audience: {{ $count }} {{ Str::plural('Recipient', $count) }}</p>
 </div>
 </div>
 <label class="relative inline-flex items-center cursor-pointer shrink-0">
 <input type="checkbox" name="send_to_subscribers" value="1" checked class="sr-only peer" id="toggle-subscribers">
 <div class="w-9 h-5 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-rose-500"></div>
 </label>
 </div>
 
 <div id="subscribers-list-box" class="transition-opacity duration-200">
 <p class="text-xs text-stone-500 font-mono bg-white p-3 rounded-xl border border-stone-200 break-words line-clamp-3" title="{{ $emailsSummary }}">
 {{ $emailsSummary }}
 </p>
 </div>
 </div>

 <!-- Manual Email Addresses -->
 <div class="mb-5">
 <label for="manual_emails" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
 Additional / Manual Emails
 </label>
 <textarea name="manual_emails" id="manual_emails" rows="3" placeholder="Enter emails manually (comma, space or line separated)... e.g. test@example.com, customer@domain.com"
 class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm placeholder-stone-400 focus:border-rose-500 focus:ring-rose-500 font-sans leading-relaxed">{{ old('manual_emails') }}</textarea>
 <p class="text-xs text-stone-400 mt-1.5">Allows you to send emails directly to custom/unlisted addresses.</p>
 @error('manual_emails')
 <p class="text-rose-500 text-xs mt-1.5 font-semibold">{{ $message }}</p>
 @enderror
 </div>

 <!-- Subject Line -->
 <div class="mb-5">
 <label for="subject" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Subject Line</label>
 <input type="text" name="subject" id="subject" required placeholder="e.g. Exclusive Weekend Sale - Up to 40% Off!" value="{{ old('subject') }}"
 class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm placeholder-stone-400 focus:border-rose-500 focus:ring-rose-500">
 @error('subject')
 <p class="text-rose-500 text-xs mt-1.5 font-semibold">{{ $message }}</p>
 @enderror
 </div>

 <!-- Message Body -->
 <div class="mb-6">
 <label for="message" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Message Content</label>
 <textarea name="message" id="message" rows="12" required placeholder="Write your campaign details or updates here..."
 class="w-full px-4 py-3 rounded-xl border border-stone-200 text-sm placeholder-stone-400 focus:border-rose-500 focus:ring-rose-500 font-sans leading-relaxed">{{ old('message') }}</textarea>
 @error('message')
 <p class="text-rose-500 text-xs mt-1.5 font-semibold">{{ $message }}</p>
 @enderror
 <p class="text-xs text-stone-400 mt-1.5">Note: Line breaks in this text box will be automatically converted to paragraphs in the styled HTML email.</p>
 </div>

 <!-- Submit Panel -->
 <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 border-t border-stone-150 pt-5 mt-6">
 <button type="submit" class="btn btn-primary w-full sm:w-auto px-6 h-10 rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-1.5">
 Send Campaign Email
 </button>
 <a href="{{ route('admin.subscribers.index') }}" class="btn btn-dark w-full sm:w-auto bg-stone-100 border-transparent hover:bg-stone-200 text-stone-600 px-5 h-10 rounded-xl text-xs font-bold flex items-center justify-center">
 Cancel
 </a>
 </div>
 </form>
</div>

@push('scripts')
<script>
 document.addEventListener('DOMContentLoaded', function() {
 const toggleSubscribers = document.getElementById('toggle-subscribers');
 const subscribersListBox = document.getElementById('subscribers-list-box');
 
 function updateSubscribersVisibility() {
 if (toggleSubscribers.checked) {
 subscribersListBox.style.opacity = '1';
 subscribersListBox.style.pointerEvents = 'auto';
 } else {
 subscribersListBox.style.opacity = '0.4';
 subscribersListBox.style.pointerEvents = 'none';
 }
 }
 
 if (toggleSubscribers) {
 toggleSubscribers.addEventListener('change', updateSubscribersVisibility);
 updateSubscribersVisibility();
 }
 });
</script>
@endpush
@endsection
