@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')
@section('page_title', 'Newsletter Subscribers')

@section('content')
<style>
 [x-cloak] { display: none !important; }
 .subscriber-row:hover .hover-actions {
 display: flex !important;
 }
 .subscriber-row:hover .date-display {
 display: none !important;
 }
</style>

<div x-data="{ showAddModal: {{ $errors->has('email') ? 'true' : 'false' }} }">
<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden flex flex-col min-h-[500px]">
 
 <!-- Gmail Header / Toolbar -->
 <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between p-3 border-b border-stone-100 gap-3 bg-stone-50/50">
 <!-- Left Tools: Select All, Refresh, Bulk Actions -->
 <div class="flex items-center gap-2">
 <!-- Select All Checkbox Wrapper -->
 <div class="flex items-center justify-center p-2 hover:bg-stone-200/60 rounded-lg transition-colors cursor-pointer" title="Select All">
 <input type="checkbox" id="select-all" class="rounded border-stone-300 text-rose-500 focus:ring-rose-500 w-4 h-4 cursor-pointer">
 </div>
 
 <!-- Refresh / Reset Button -->
 <a href="{{ route('admin.subscribers.index') }}" class="p-2 text-stone-500 hover:text-stone-850 hover:bg-stone-200/60 rounded-lg transition-colors" title="Refresh">
 <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path></svg>
 </a>

 <!-- Bulk Actions (Visible only when checkboxes checked) -->
 <div id="bulk-actions" class="hidden flex items-center gap-1.5 border-l border-stone-200 pl-3">
 <button type="button" onclick="document.getElementById('subscribers-form').submit();"
 class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg transition-colors flex items-center gap-1 text-xs font-bold" title="Send email to selected">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
 <span class="hidden xs:inline">Compose to Selected</span>
 </button>
 </div>
 </div>

 <!-- Middle Tools: Search Box -->
 <form method="GET" action="{{ route('admin.subscribers.index') }}" class="flex-1 max-w-md relative flex items-center">
 <span class="absolute left-3 text-stone-400">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
 </span>
 <input type="text" name="q" value="{{ request('q') }}" placeholder="Search subscribers..." 
 class="w-full bg-stone-100 hover:bg-stone-200/50 focus:bg-white border border-transparent focus:border-stone-200 focus:ring-0 rounded-full text-xs pl-9 pr-8 py-2 h-9 transition-all text-stone-700">
 @if(request()->filled('q'))
 <a href="{{ route('admin.subscribers.index') }}" class="absolute right-3 text-stone-400 hover:text-stone-600 transition-colors text-xs" title="Clear Search">
 
 </a>
 @endif
 </form>

 <!-- Right Tools: Compose Campaign & Add Subscriber Buttons -->
 <div class="flex items-center gap-2">
 <!-- Add Subscriber button -->
 <button type="button" @click="showAddModal = true"
 class="h-9 px-3 sm:px-3.5 rounded-full border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold flex items-center gap-1.5 shadow-sm transition-all whitespace-nowrap">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.111c0-1.748 1.417-3.167 3.167-3.167h4.167c1.748 0 3.167 1.419 3.167 3.167v.111c0 .546-.356 1.025-.866 1.168L10.5 21H4.5l-.866-.597a1.196 1.196 0 01-.634-1.168z"></path></svg>
 <span class="hidden sm:inline">Add Subscriber</span>
 <span class="sm:hidden">Add</span>
 </button>

 <!-- Compose button (Primary Gmail Pill) -->
 <a href="{{ route('admin.subscribers.compose') }}" 
 class="h-9 px-3.5 sm:px-4 rounded-full bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold flex items-center gap-1.5 shadow-md shadow-rose-500/10 hover:shadow-rose-500/20 transition-all whitespace-nowrap">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"></path></svg>
 <span class="hidden sm:inline">Compose Campaign</span>
 <span class="sm:hidden">Compose</span>
 </a>
 </div>
 </div>

 <!-- Subscriber List Items -->
 <form method="POST" action="{{ route('admin.subscribers.composePost') }}" id="subscribers-form" class="flex-1 flex flex-col">
 @csrf
 <div class="divide-y divide-stone-100 flex-1 flex flex-col">
 @forelse($subscribers as $index => $subscriber)
 @php
 // Dynamic color for avatar based on email characters
 $colors = ['bg-rose-100 text-rose-700', 'bg-blue-100 text-blue-700', 'bg-emerald-100 text-emerald-700', 'bg-amber-100 text-amber-700', 'bg-purple-100 text-purple-700', 'bg-teal-100 text-teal-700', 'bg-indigo-100 text-indigo-700'];
 $colorIndex = (ord(strtolower($subscriber->email[0])) + strlen($subscriber->email)) % count($colors);
 $avatarColor = $colors[$colorIndex];
 $initial = strtoupper($subscriber->email[0]);
 @endphp
 <div class="group flex items-center justify-between p-3.5 hover:bg-stone-50/80 transition-colors relative cursor-pointer subscriber-row" onclick="toggleRowCheckbox(this, event)">
 <!-- Left: Checkbox + Avatar + Email -->
 <div class="flex items-center gap-3.5 min-w-0 pr-2">
 <!-- Checkbox -->
 <div class="checkbox-container flex items-center justify-center shrink-0" onclick="event.stopPropagation()">
 <input type="checkbox" name="selected_subscribers[]" value="{{ $subscriber->id }}" 
 class="subscriber-checkbox rounded border-stone-300 text-rose-500 focus:ring-rose-500 w-4 h-4 cursor-pointer">
 </div>

 <!-- Avatar Initials -->
 <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $avatarColor }} shrink-0 select-none">
 {{ $initial }}
 </div>

 <!-- Email and info -->
 <div class="min-w-0">
 <p class="text-sm font-bold text-stone-900 truncate">{{ $subscriber->email }}</p>
 <p class="text-[11px] text-stone-400 font-mono mt-0.5">Subscriber ID: #{{ $subscriber->id }}</p>
 </div>
 </div>

 <!-- Right: Date or Actions -->
 <div class="flex items-center shrink-0 justify-end gap-1">
 <!-- Date Display (Hidden on mobile or hover) -->
 <span class="text-xs text-stone-400 date-display font-mono hidden sm:inline-block">
 {{ $subscriber->subscribed_at ? $subscriber->subscribed_at->format('M d, Y') : 'N/A' }}
 </span>
 
 <!-- Actions (Always visible on mobile, visible on hover on desktop) -->
 <div class="flex sm:hidden group-hover:flex items-center gap-1 transition-all duration-200">
 <!-- Send Mail Action -->
 <button type="button" onclick="event.stopPropagation(); window.location.href='{{ route('admin.subscribers.compose') }}?ids={{ $subscriber->id }}';" 
 class="w-8 h-8 rounded-full hover:bg-stone-200/80 flex items-center justify-center text-stone-600 hover:text-stone-900 transition-colors" title="Send Email">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
 </button>
 <!-- Delete Action -->
 <button type="button" onclick="event.stopPropagation(); if(confirm('Are you sure you want to remove this subscriber?')) { document.getElementById('delete-form-{{ $subscriber->id }}').submit(); }" 
 class="w-8 h-8 rounded-full hover:bg-rose-50 flex items-center justify-center text-stone-500 hover:text-rose-600 transition-colors" title="Delete Subscriber">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
 </button>
 </div>
 </div>
 </div>
 @empty
 <div class="flex-1 flex flex-col items-center justify-center p-12 text-stone-400 bg-stone-50/20 my-16">
 <svg class="w-12 h-12 text-stone-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path></svg>
 <p class="text-sm font-medium">No subscribers found.</p>
 </div>
 @endforelse
 </div>

 <!-- Pagination -->
 @if($subscribers->hasPages())
 <div class="p-4 border-t border-stone-100 bg-stone-50/50">
 {{ $subscribers->links() }}
 </div>
 @endif
 </form>
</div>

<!-- Separate Delete Forms to avoid form nesting -->
@foreach($subscribers as $subscriber)
 <form method="POST" action="{{ route('admin.subscribers.destroy', $subscriber->id) }}" id="delete-form-{{ $subscriber->id }}" style="display:none;">
 @csrf
 @method('DELETE')
 </form>
@endforeach

<!-- Modal for adding subscriber -->
<div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-x-hidden overflow-y-auto outline-none focus:outline-none" x-cloak>
 <div class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm transition-opacity" @click="showAddModal = false"></div>
 <div class="relative w-full max-w-md mx-auto my-6 p-6">
 <div class="relative flex flex-col w-full bg-white border border-stone-200 rounded-2xl shadow-xl outline-none focus:outline-none p-6">
 <!-- Header -->
 <div class="flex justify-between items-start mb-4">
 <h3 class="text-lg font-bold text-stone-900">Add New Subscriber</h3>
 <button @click="showAddModal = false" class="text-stone-400 hover:text-stone-600">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
 </button>
 </div>
 <!-- Content -->
 <form method="POST" action="{{ route('admin.subscribers.store') }}" class="space-y-4">
 @csrf
 <div>
 <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Email Address</label>
 <input type="email" name="email" id="email" required placeholder="Enter subscriber email..." value="{{ old('email') }}"
 class="w-full px-4 py-2.5 rounded-xl border border-stone-250 text-sm placeholder-stone-400 focus:border-rose-500 focus:ring-rose-500 @error('email') border-rose-500 @enderror">
 @error('email')
 <p class="text-rose-500 text-xs mt-1.5 font-semibold">{{ $message }}</p>
 @enderror
 </div>
 
 <!-- Footer buttons -->
 <div class="flex justify-end gap-3 pt-4 border-t border-stone-100">
 <button type="button" @click="showAddModal = false" class="px-4 py-2 border border-stone-200 text-stone-600 rounded-xl text-sm font-semibold hover:bg-stone-50">
 Cancel
 </button>
 <button type="submit" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-sm font-semibold transition-all">
 Add Subscriber
 </button>
 </div>
 </form>
 </div>
 </div>
</div>
</div>

@push('scripts')
<script>
 document.addEventListener('DOMContentLoaded', function() {
 const selectAllCheckbox = document.getElementById('select-all');
 const subscriberCheckboxes = document.querySelectorAll('.subscriber-checkbox');
 const bulkActions = document.getElementById('bulk-actions');

 function updateSendButtonState() {
 const checkedCount = document.querySelectorAll('.subscriber-checkbox:checked').length;
 if (bulkActions) {
 if (checkedCount > 0) {
 bulkActions.classList.remove('hidden');
 bulkActions.classList.add('flex');
 } else {
 bulkActions.classList.remove('flex');
 bulkActions.classList.add('hidden');
 }
 }
 }

 if (selectAllCheckbox) {
 selectAllCheckbox.addEventListener('change', function() {
 subscriberCheckboxes.forEach(cb => {
 cb.checked = selectAllCheckbox.checked;
 });
 updateSendButtonState();
 });
 }

 subscriberCheckboxes.forEach(cb => {
 cb.addEventListener('change', function() {
 if (!this.checked) {
 selectAllCheckbox.checked = false;
 } else {
 const allChecked = document.querySelectorAll('.subscriber-checkbox:checked').length === subscriberCheckboxes.length;
 selectAllCheckbox.checked = allChecked;
 }
 updateSendButtonState();
 });
 });

 // Expose row-clicking toggle function globally
 window.toggleRowCheckbox = function(row, event) {
 // Avoid toggling if user clicks on specific controls (buttons, checkbox wrapper, links)
 if (
 event.target.closest('.checkbox-container') || 
 event.target.closest('button') || 
 event.target.closest('a') || 
 event.target.type === 'checkbox'
 ) {
 return;
 }
 const checkbox = row.querySelector('.subscriber-checkbox');
 if (checkbox) {
 checkbox.checked = !checkbox.checked;
 checkbox.dispatchEvent(new Event('change'));
 }
 };
 });
</script>
@endpush
@endsection
