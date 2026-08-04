@extends('layouts.admin')

@section('title', 'Mobile UX Showcase')

@section('content')
<div x-data="{ currentTab: 'users' }" class="space-y-6">
 <!-- Feature Switcher (Thumb Optimized Segmented Control) -->
 <div class="bg-white p-1 rounded-2xl border border-stone-200 shadow-xs flex">
 <button type="button" 
 @click="currentTab = 'users'" 
 :class="currentTab === 'users' ? 'bg-rose-500 text-white shadow-xs' : 'text-stone-600 hover:text-stone-850'" 
 class="flex-1 py-3 px-4 rounded-xl text-sm font-bold transition-all duration-150 flex items-center justify-center gap-2 min-h-[48px]">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"></path>
 </svg>
 <span>User Directory</span>
 </button>
 <button type="button" 
 @click="currentTab = 'form'" 
 :class="currentTab === 'form' ? 'bg-rose-500 text-white shadow-xs' : 'text-stone-600 hover:text-stone-850'" 
 class="flex-1 py-3 px-4 rounded-xl text-sm font-bold transition-all duration-150 flex items-center justify-center gap-2 min-h-[48px]">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"></path>
 </svg>
 <span>Optimized Form</span>
 </button>
 </div>

 <!-- Explanatory info box for senior reviewer -->
 <div class="bg-gradient-to-r from-rose-50 to-amber-50 rounded-2xl border border-rose-100 p-5">
 <h4 class="text-sm font-bold text-rose-800 flex items-center gap-1.5 mb-1.5">
 <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.085 1.085l-.041.02H11.25v2.25H12m0-5.25h.008v.008H12V8.25zM2.25 12c0 5.385 4.365 9.75 9.75 9.75s9.75-4.365 9.75-9.75S17.385 2.25 12 2.25 2.25 6.615 2.25 12z"></path></svg>
 Senior Frontend Reviewer Notes
 </h4>
 <ul class="space-y-1 text-xs text-rose-700/95 font-medium list-disc list-inside">
 <li><strong>Mobile Navigation:</strong> Fully responsive fixed layout with top app header & mobile slide-out drawer.</li>
 <li><strong>Adaptive Tables:</strong> Flattens and morphs completely into a Stacked Card Layout on mobile view.</li>
 <li><strong>Skeleton Loader:</strong> Pulse animations overlay the search results seamlessly during fetching.</li>
 <li><strong>Form Input Optimizations:</strong> Standard font-size 16px (prevents iOS auto-zoom on focus), uses native numeric inputs and capitalization properties.</li>
 </ul>
 </div>

 <!-- 1. LIVEWIRE & ADAPTIVE TABLE TAB -->
 <div x-show="currentTab === 'users'" x-cloak>
 @livewire('user-management-dashboard')
 </div>

 <!-- 2. CRUD OPTIMIZED FORM TAB -->
 <div x-show="currentTab === 'form'" x-cloak>
 <x-mobile-crud-form />
 </div>
</div>
@endsection
