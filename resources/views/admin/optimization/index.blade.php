@extends('layouts.admin')

@section('title', 'cPanel Realtime Resource Statistics & Server Optimization — Admin Panel')
@section('page_title', 'Server Optimization')

@section('content')
<div x-data="{
 isRefreshing: false,
 toastShow: false,
 toastMessage: '',
 toastType: 'success',
 showLogs: false,
 
 notify(msg, type = 'success') {
 this.toastMessage = msg;
 this.toastType = type;
 this.toastShow = true;
 setTimeout(() => this.toastShow = false, 4000);
 }
}" class="max-w-7xl mx-auto space-y-6">

 <!-- Flash Session Messages -->
 @if(session('success'))
 <div x-data="{ show: true }" x-show="show" class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 flex items-center justify-between gap-4 shadow-2xs">
 <div class="flex items-center gap-3">
 <div class="p-2 rounded-xl bg-emerald-500 text-white shrink-0 shadow-2xs">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
 </div>
 <p class="text-sm font-semibold">{{ session('success') }}</p>
 </div>
 <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-950 p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
 </div>
 @endif

 <!-- Header Card (Matching ShohojKena Admin Theme) -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
 <div class="flex items-center gap-3.5">
 <div class="p-3 rounded-2xl bg-rose-50 text-rose-500 border border-rose-100/80 shadow-2xs shrink-0">
 <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
 </svg>
 </div>
 <div>
 <div class="flex flex-wrap items-center gap-2">
 <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">cPanel Resource Monitor</h1>
 <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
 <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
 <span>Live Sync Active</span>
 </span>
 </div>
 <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Real-time cPanel CPU, Physical RAM, Disk Quota, processes, and memory cleanup.</p>
 </div>
 </div>

 <div class="flex items-center gap-3 shrink-0">
 <button type="button" @click="fetchLiveStats(true)" :disabled="isRefreshing" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs bg-stone-100 hover:bg-stone-200 text-stone-700 border border-stone-200 transition-all active:scale-95 cursor-pointer disabled:opacity-60">
 <svg :class="isRefreshing ? 'animate-spin' : ''" class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
 </svg>
 <span x-text="isRefreshing ? 'Syncing...' : 'Sync Stats'"></span>
 </button>

 <button type="button" onclick="runOptimization('{{ route('admin.optimization.optimizeAll') }}', this)" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-rose-500 hover:bg-rose-600 shadow-sm hover:shadow-md transition-all active:scale-95 cursor-pointer">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
 </svg>
 <span>Run Full Optimization</span>
 </button>
 </div>
 </div>

 <!-- Quick Environment Stats Cards -->
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
 <!-- PHP Version -->
 <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3.5">
 <div class="p-2.5 rounded-xl bg-purple-50 text-purple-600 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"/></svg>
 </div>
 <div class="min-w-0">
 <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">PHP Version</p>
 <h3 class="text-sm sm:text-base font-bold text-stone-900 truncate">v{{ phpversion() }}</h3>
 </div>
 </div>

 <!-- PHP RAM Limit -->
 <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3.5">
 <div class="p-2.5 rounded-xl bg-blue-50 text-blue-600 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
 </div>
 <div class="min-w-0">
 <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">RAM Limit</p>
 <h3 class="text-sm sm:text-base font-bold text-stone-900 truncate">{{ $ram['php_memory_limit'] }}</h3>
 </div>
 </div>

 <!-- Peak Memory -->
 <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3.5">
 <div class="p-2.5 rounded-xl bg-amber-50 text-amber-600 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
 </div>
 <div class="min-w-0">
 <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Peak Memory</p>
 <h3 class="text-sm sm:text-base font-bold text-stone-900 truncate">{{ $ram['php_memory_peak'] }}</h3>
 </div>
 </div>

 <!-- OPcache Status -->
 <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3.5">
 <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-600 shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 </div>
 <div class="min-w-0">
 <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">OPcache Engine</p>
 <h3 class="text-sm sm:text-base font-bold {{ $opcacheEnabled ? 'text-emerald-600' : 'text-stone-700' }} truncate">
 {{ $opcacheEnabled ? 'Active' : 'Disabled' }}
 </h3>
 </div>
 </div>
 </div>

 <!-- cPanel Realtime 9-Metric Cards Grid -->
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
 
 <!-- 1. CPU Usage -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-purple-50 text-purple-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
 </div>
 <span>CPU Usage</span>
 </span>
 <span id="stat-cpu-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-purple-100 text-purple-700 transition-all font-mono">
 {{ $cpanelStats['cpu']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-cpu-bar" class="h-full bg-purple-600 rounded-full transition-all duration-500" style="width: {{ $cpanelStats['cpu']['percent'] }}%"></div>
 </div>
 </div>

 <!-- 2. Disk Usage -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s-8 1.79-8-4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
 </div>
 <span>Disk Usage</span>
 </span>
 <span id="stat-disk-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-700 transition-all font-mono">
 {{ $cpanelStats['disk']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-disk-bar" class="h-full bg-emerald-500 rounded-full transition-all duration-500" style="width: {{ $cpanelStats['disk']['percent'] }}%"></div>
 </div>
 </div>

 <!-- 3. Physical Memory Usage -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-blue-50 text-blue-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
 </div>
 <span>Physical Memory Usage</span>
 </span>
 <span id="stat-ram-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-blue-100 text-blue-700 transition-all font-mono">
 {{ $cpanelStats['ram']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-ram-bar" class="h-full bg-blue-600 rounded-full transition-all duration-500" style="width: {{ $cpanelStats['ram']['percent'] }}%"></div>
 </div>
 </div>

 <!-- 4. Database Disk Usage -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-indigo-50 text-indigo-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s-8 1.79-8-4"/></svg>
 </div>
 <span>Database Disk Usage</span>
 </span>
 <span id="stat-db_disk-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-indigo-100 text-indigo-700 transition-all font-mono">
 {{ $cpanelStats['db_disk']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-db_disk-bar" class="h-full bg-indigo-500 rounded-full transition-all duration-500" style="width: {{ max(1, $cpanelStats['db_disk']['percent']) }}%"></div>
 </div>
 </div>

 <!-- 5. Entry Processes -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-teal-50 text-teal-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
 </div>
 <span>Entry Processes</span>
 </span>
 <span id="stat-entry_processes-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-teal-100 text-teal-700 transition-all font-mono">
 {{ $cpanelStats['entry_processes']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-entry_processes-bar" class="h-full bg-teal-500 rounded-full transition-all duration-500" style="width: {{ $cpanelStats['entry_processes']['percent'] }}%"></div>
 </div>
 </div>

 <!-- 6. Number of Processes -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-amber-50 text-amber-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
 </div>
 <span>Number of Processes</span>
 </span>
 <span id="stat-processes-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-700 transition-all font-mono">
 {{ $cpanelStats['processes']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-processes-bar" class="h-full bg-amber-500 rounded-full transition-all duration-500" style="width: {{ max(1, $cpanelStats['processes']['percent']) }}%"></div>
 </div>
 </div>

 <!-- 7. I/O Usage -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-rose-50 text-rose-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
 </div>
 <span>I/O Usage</span>
 </span>
 <span id="stat-io_usage-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-rose-100 text-rose-700 transition-all font-mono">
 {{ $cpanelStats['io_usage']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-io_usage-bar" class="h-full bg-rose-500 rounded-full transition-all duration-500" style="width: {{ max(1, $cpanelStats['io_usage']['percent']) }}%"></div>
 </div>
 </div>

 <!-- 8. IOPS -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-cyan-50 text-cyan-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
 </div>
 <span>IOPS</span>
 </span>
 <span id="stat-iops-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-cyan-100 text-cyan-700 transition-all font-mono">
 {{ $cpanelStats['iops']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-iops-bar" class="h-full bg-cyan-500 rounded-full transition-all duration-500" style="width: {{ $cpanelStats['iops']['percent'] }}%"></div>
 </div>
 </div>

 <!-- 9. Bandwidth -->
 <div class="bg-white p-5 rounded-2xl border border-stone-200/60 shadow-sm space-y-3 transition-all hover:shadow-md">
 <div class="flex justify-between items-center gap-2">
 <span class="font-bold text-sm text-stone-800 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-sky-50 text-sky-600 shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 01-.777-1.938M12 18.354a8.97 8.97 0 003.09-1.95m-3.09 1.95A8.97 8.97 0 018.91 16.4M12 18.354V21M3.5 12a8.5 8.5 0 1117 0A8.5 8.5 0 013.5 12z"/></svg>
 </div>
 <span>Bandwidth</span>
 </span>
 <span id="stat-bandwidth-label" class="text-xs font-extrabold px-2.5 py-0.5 rounded-md bg-sky-100 text-sky-700 transition-all font-mono">
 {{ $cpanelStats['bandwidth']['label'] }}
 </span>
 </div>
 <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden">
 <div id="stat-bandwidth-bar" class="h-full bg-sky-500 rounded-full transition-all duration-500" style="width: {{ max(1, $cpanelStats['bandwidth']['percent']) }}%"></div>
 </div>
 </div>

 </div>

 <!-- Optimization Tools Section Cards -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-6 space-y-5">
 <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-stone-100 pb-4">
 <div>
 <h3 class="text-base sm:text-lg font-bold text-stone-900">Quick Server Optimization Tools</h3>
 <p class="text-xs text-stone-400 mt-0.5">Clean cache, logs, OPcache bytecode, and free RAM in one click.</p>
 </div>
 <span class="text-xs font-semibold text-stone-400 bg-stone-100 px-3 py-1 rounded-full w-fit">4 Cleanup Modules</span>
 </div>

 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
 
 <!-- Module 1: Clear Cache -->
 <div class="p-5 border border-stone-200/70 rounded-xl bg-stone-50/50 hover:bg-white hover:border-rose-200 transition-all flex flex-col justify-between space-y-4">
 <div class="space-y-3">
 <div class="flex items-center justify-between">
 <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center font-bold shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.678 48.678 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7c-.017.22-.032.441-.046.662M4.5 12c0 1.232.046 2.453.138 3.662a4.006 4.006 0 003.7 3.7 48.656 48.656 0 007.324 0 4.006 4.006 0 003.7-3.7c.017-.22.032-.441.046-.662M4.5 12h15"/></svg>
 </div>
 <span id="size-cache" class="text-[11px] font-extrabold bg-stone-200/70 text-stone-700 px-2.5 py-0.5 rounded-md font-mono">
 {{ $sizes['cache'] }}
 </span>
 </div>
 <div>
 <h4 class="font-bold text-sm text-stone-800">Clear App Cache</h4>
 <p class="text-xs text-stone-500 mt-0.5">Clears views, routes, & config caches.</p>
 </div>
 </div>
 <button type="button" onclick="runOptimization('{{ route('admin.optimization.clearCache') }}', this)" class="w-full py-2.5 px-3 rounded-lg bg-white border border-stone-300 text-stone-700 font-bold text-xs hover:bg-stone-100 hover:text-stone-900 transition-colors shadow-2xs cursor-pointer">
 Clear Cache
 </button>
 </div>

 <!-- Module 2: Clean Logs -->
 <div class="p-5 border border-stone-200/70 rounded-xl bg-stone-50/50 hover:bg-white hover:border-amber-200 transition-all flex flex-col justify-between space-y-4">
 <div class="space-y-3">
 <div class="flex items-center justify-between">
 <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center font-bold shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
 </div>
 <span id="size-logs" class="text-[11px] font-extrabold bg-stone-200/70 text-stone-700 px-2.5 py-0.5 rounded-md font-mono">
 {{ $sizes['logs'] }}
 </span>
 </div>
 <div>
 <h4 class="font-bold text-sm text-stone-800">Clean Log Files</h4>
 <p class="text-xs text-stone-500 mt-0.5">Truncates system log files.</p>
 </div>
 </div>
 <button type="button" onclick="runOptimization('{{ route('admin.optimization.clearLogs') }}', this)" class="w-full py-2.5 px-3 rounded-lg bg-white border border-stone-300 text-stone-700 font-bold text-xs hover:bg-stone-100 hover:text-stone-900 transition-colors shadow-2xs cursor-pointer">
 Clean Logs
 </button>
 </div>

 <!-- Module 3: Free RAM -->
 <div class="p-5 border border-stone-200/70 rounded-xl bg-stone-50/50 hover:bg-white hover:border-blue-200 transition-all flex flex-col justify-between space-y-4">
 <div class="space-y-3">
 <div class="flex items-center justify-between">
 <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center font-bold shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
 </div>
 <span class="text-[11px] font-extrabold bg-blue-100 text-blue-800 px-2.5 py-0.5 rounded-md font-mono">
 RAM Reset
 </span>
 </div>
 <div>
 <h4 class="font-bold text-sm text-stone-800">Free RAM & Workers</h4>
 <p class="text-xs text-stone-500 mt-0.5">Resets PHP worker processes.</p>
 </div>
 </div>
 <button type="button" onclick="runOptimization('{{ route('admin.optimization.freeRam') }}', this)" class="w-full py-2.5 px-3 rounded-lg bg-white border border-stone-300 text-stone-700 font-bold text-xs hover:bg-stone-100 hover:text-stone-900 transition-colors shadow-2xs cursor-pointer">
 Free RAM & Reset
 </button>
 </div>

 <!-- Module 4: Purge Sessions -->
 <div class="p-5 border border-stone-200/70 rounded-xl bg-stone-50/50 hover:bg-white hover:border-emerald-200 transition-all flex flex-col justify-between space-y-4">
 <div class="space-y-3">
 <div class="flex items-center justify-between">
 <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center font-bold shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
 </div>
 <span id="size-sessions" class="text-[11px] font-extrabold bg-stone-200/70 text-stone-700 px-2.5 py-0.5 rounded-md font-mono">
 {{ $sizes['sessions'] }}
 </span>
 </div>
 <div>
 <h4 class="font-bold text-sm text-stone-800">Clear Sessions</h4>
 <p class="text-xs text-stone-500 mt-0.5">Purges old guest sessions.</p>
 </div>
 </div>
 <button type="button" onclick="runOptimization('{{ route('admin.optimization.clearSessions') }}', this)" class="w-full py-2.5 px-3 rounded-lg bg-white border border-stone-300 text-stone-700 font-bold text-xs hover:bg-stone-100 hover:text-stone-900 transition-colors shadow-2xs cursor-pointer">
 Purge Sessions
 </button>
 </div>

 <!-- Module 5: Instant Search Indexing (IndexNow) -->
 <div class="p-5 border border-stone-200/70 rounded-xl bg-stone-50/50 hover:bg-white hover:border-emerald-200 transition-all flex flex-col justify-between space-y-4">
 <div class="space-y-3">
 <div class="flex items-center justify-between">
 <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold shrink-0">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
 </div>
 <span class="text-[11px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-md font-mono">
 IndexNow
 </span>
 </div>
 <div>
 <h4 class="font-bold text-sm text-stone-800">Submit to Search Engines</h4>
 <p class="text-xs text-stone-500 mt-0.5">Instantly pings IndexNow for all 42 URLs.</p>
 </div>
 </div>
 <button type="button" onclick="runOptimization('{{ route('admin.optimization.submitIndexNow') }}', this)" class="w-full py-2.5 px-3 rounded-lg bg-white border border-stone-300 text-stone-700 font-bold text-xs hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-300 transition-colors shadow-2xs cursor-pointer">
 Submit IndexNow
 </button>
 </div>

 </div>
 </div>

 <!-- Daily Maintenance Log Terminal Card (Collapsible) -->
 @if($lastCronLog)
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-6 space-y-3">
 <div class="flex items-center justify-between cursor-pointer select-none" @click="showLogs = !showLogs">
 <div class="flex items-center gap-2.5">
 <div class="p-2 rounded-xl bg-stone-100 text-stone-700">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z"/></svg>
 </div>
 <div>
 <h3 class="text-sm font-bold text-stone-900">Daily Maintenance Cron Log</h3>
 <p class="text-xs text-stone-400">Latest execution log from automated server cron jobs.</p>
 </div>
 </div>
 <button type="button" class="text-stone-400 hover:text-stone-700 p-1 rounded-lg transition-colors">
 <svg :class="showLogs ? 'rotate-180' : ''" class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
 </button>
 </div>

 <div x-show="showLogs" x-cloak x-transition class="pt-2">
 <div class="bg-stone-950 p-4 rounded-xl border border-stone-800 text-emerald-400 font-mono text-xs overflow-x-auto max-h-60 scrollbar-none">
 <pre class="whitespace-pre-wrap leading-relaxed">{{ $lastCronLog }}</pre>
 </div>
 </div>
 </div>
 @endif

 <!-- Toast Notification Banner -->
 <div x-show="toastShow" x-cloak
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0 translate-y-4"
 x-transition:enter-end="opacity-100 translate-y-0"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100 translate-y-0"
 x-transition:leave-end="opacity-0 translate-y-4"
 :class="toastType === 'success' ? 'bg-emerald-600' : 'bg-rose-600'"
 class="fixed bottom-6 right-6 z-50 text-white px-5 py-3.5 rounded-2xl shadow-2xl text-xs font-bold flex items-center gap-3">
 <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
 </svg>
 <span x-text="toastMessage"></span>
 </div>

</div>

<script>
 // Live AJAX Auto-Refresh function for Realtime Statistics
 function fetchLiveStats(manual = false) {
 const root = document.querySelector('[x-data]');
 if (manual && root && root.__x) {
 root.__x.$data.isRefreshing = true;
 }

 fetch("{{ route('admin.optimization.apiStats') }}", {
 method: 'GET',
 headers: {
 'Accept': 'application/json',
 'X-Requested-With': 'XMLHttpRequest'
 }
 })
 .then(res => res.json())
 .then(data => {
 if (manual && root && root.__x) {
 setTimeout(() => root.__x.$data.isRefreshing = false, 400);
 }

 if (data.success && data.cpanelStats) {
 const stats = data.cpanelStats;
 for (const [key, stat] of Object.entries(stats)) {
 const labelEl = document.getElementById(`stat-${key}-label`);
 const barEl = document.getElementById(`stat-${key}-bar`);
 
 if (labelEl) labelEl.textContent = stat.label;
 if (barEl) barEl.style.width = Math.max(1, stat.percent) + '%';
 }

 if (data.sizes) {
 const sizeCache = document.getElementById('size-cache');
 const sizeLogs = document.getElementById('size-logs');
 const sizeSessions = document.getElementById('size-sessions');
 if (sizeCache) sizeCache.textContent = data.sizes.cache;
 if (sizeLogs) sizeLogs.textContent = data.sizes.logs;
 if (sizeSessions) sizeSessions.textContent = data.sizes.sessions;
 }
 }
 })
 .catch(err => {
 if (manual && root && root.__x) {
 root.__x.$data.isRefreshing = false;
 }
 console.error('Live stats refresh error:', err);
 });
 }

    // Smart Auto Refresh: Sync every 15 seconds only when user is viewing the page (saves CPU)
    let autoSyncTimer = setInterval(() => {
        if (!document.hidden) {
            fetchLiveStats(false);
        }
    }, 15000);

    // Refresh immediately when returning to tab
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            fetchLiveStats(false);
        }
    });

 function runOptimization(url, btnElement) {
 if (!btnElement) return;

 const originalText = btnElement.innerHTML;
 btnElement.disabled = true;
 btnElement.innerHTML = `
 <svg class="animate-spin h-4 w-4 text-current inline-block mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 Processing...
 `;

 fetch(url, {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'Accept': 'application/json',
 'X-Requested-With': 'XMLHttpRequest',
 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
 }
 })
 .then(async res => {
 let data;
 try {
 data = await res.json();
 } catch (e) {
 data = { success: false, message: 'Server error (' + res.status + ')' };
 }
 btnElement.disabled = false;
 btnElement.innerHTML = originalText;

 const root = document.querySelector('[x-data]');
 if (res.ok && data.success) {
 if (root && root.__x) {
 root.__x.$data.notify(data.message, 'success');
 } else if (window.flash) {
 window.flash(data.message, 'success');
 } else {
 alert(data.message);
 }
 // Fetch stats immediately and once again after LiteSpeed worker refresh
 fetchLiveStats(true);
 setTimeout(() => fetchLiveStats(true), 1500);
 } else {
 const msg = data.message || 'Error occurred during optimization.';
 if (root && root.__x) {
 root.__x.$data.notify(msg, 'error');
 } else if (window.flash) {
 window.flash(msg, 'error');
 } else {
 alert(msg);
 }
 }
 })
 .catch(err => {
 console.error(err);
 btnElement.disabled = false;
 btnElement.innerHTML = originalText;
 const msg = (err && err.message) ? err.message : 'Something went wrong during optimization.';
 const root = document.querySelector('[x-data]');
 if (root && root.__x) {
 root.__x.$data.notify(msg, 'error');
 } else if (window.flash) {
 window.flash(msg, 'error');
 } else {
 alert(msg);
 }
 });
 }
</script>
@endsection
