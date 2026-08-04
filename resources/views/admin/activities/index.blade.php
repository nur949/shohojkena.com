@extends('layouts.admin')

@section('title', 'Activity History')
@section('page_title', 'Activity History')

@section('content')
<div class="space-y-4 sm:space-y-6" x-data="{ showClearModal: false, selectedLogProperties: null }">
 
 <!-- Top Action Headers / Stat cards -->
 <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4">
 <div>
 <p class="text-xs sm:text-sm text-stone-500">Track and monitor all operations and events performed by admins and staff.</p>
 </div>
 <button @click="showClearModal = true" class="w-full sm:w-auto flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs sm:text-sm font-semibold transition-all border border-rose-100 shadow-sm shrink-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
 </svg>
 Clear Activity History
 </button>
 </div>

 <!-- Quick Stats Grid -->
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6">
 <!-- Stat 1 -->
 <div class="bg-white rounded-2xl border border-stone-250/60 shadow-sm p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4">
 <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
 </svg>
 </div>
 <div>
 <span class="text-[10px] sm:text-xs font-semibold text-stone-400 uppercase tracking-wider block">Total Logged Activities</span>
 <span class="text-xl sm:text-2xl font-bold text-stone-800">{{ \App\Models\ActivityLog::count() }}</span>
 </div>
 </div>
 <!-- Stat 2 -->
 <div class="bg-white rounded-2xl border border-stone-250/60 shadow-sm p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4">
 <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-2-2m0 0l-2 2m2-2v6m-5-10V6a2 2 0 012-2h2a2 2 0 012 2v4m0 0h5a2 2 0 012 2v3m-2 4h1a2 2 0 002-2v-5a2 2 0 00-2-2H9z"></path>
 </svg>
 </div>
 <div>
 <span class="text-[10px] sm:text-xs font-semibold text-stone-400 uppercase tracking-wider block">Logins Today</span>
 <span class="text-xl sm:text-2xl font-bold text-stone-800">{{ \App\Models\ActivityLog::where('action', 'login')->whereDate('created_at', now())->count() }}</span>
 </div>
 </div>
 <!-- Stat 3 -->
 <div class="bg-white rounded-2xl border border-stone-250/60 shadow-sm p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4">
 <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
 </svg>
 </div>
 <div>
 <span class="text-[10px] sm:text-xs font-semibold text-stone-400 uppercase tracking-wider block">Updates Today</span>
 <span class="text-xl sm:text-2xl font-bold text-stone-800">{{ \App\Models\ActivityLog::where('action', 'updated')->whereDate('created_at', now())->count() }}</span>
 </div>
 </div>
 </div>

 <!-- Filter Card -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 sm:p-5">
 <form method="GET" action="{{ route('admin.activities.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4 items-end">
 <!-- Search field -->
 <div class="sm:col-span-2 lg:col-span-2">
 <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1.5 sm:mb-2">Search Logs</label>
 <div class="relative">
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by description, IP address..." class="w-full pl-10 pr-4 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500">
 <svg class="w-5 h-5 text-stone-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
 </svg>
 </div>
 </div>

 <!-- User filter -->
 <div>
 <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1.5 sm:mb-2">User / Staff</label>
 <select name="user_id" class="w-full px-3 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500">
 <option value="">All Users</option>
 @foreach($users as $user)
 <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
 @endforeach
 </select>
 </div>

 <!-- Action filter -->
 <div>
 <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-1.5 sm:mb-2">Action</label>
 <select name="action" class="w-full px-3 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500">
 <option value="">All Actions</option>
 <option value="created" {{ request('action') === 'created' ? 'selected' : '' }}>Created</option>
 <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>Updated</option>
 <option value="deleted" {{ request('action') === 'deleted' ? 'selected' : '' }}>Deleted</option>
 <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
 <option value="logout" {{ request('action') === 'logout' ? 'selected' : '' }}>Logout</option>
 </select>
 </div>

 <!-- Actions button -->
 <div class="sm:col-span-2 lg:col-span-1 flex gap-2 w-full">
 <button type="submit" class="flex-1 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-sm font-semibold transition-all shadow-sm">
 Filter
 </button>
 @if(request()->anyFilled(['search', 'user_id', 'action', 'date']))
 <a href="{{ route('admin.activities.index') }}" class="px-3.5 py-2 bg-stone-100 hover:bg-stone-200 text-stone-600 rounded-xl text-sm font-semibold transition-all flex items-center justify-center" title="Reset Filters">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 15.21M17 8H21V4"></path>
 </svg>
 </a>
 @endif
 </div>
 </form>
 </div>

 <!-- Activity Log List Card -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop / Tablet Table View (md:block) -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 border-b border-stone-100 text-xs font-bold text-stone-500 uppercase tracking-wider">
 <th class="p-4 pl-6">Performed By</th>
 <th class="p-4">Action</th>
 <th class="p-4">Resource Target</th>
 <th class="p-4">Description</th>
 <th class="p-4">IP & Device</th>
 <th class="p-4 pr-6">Time</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($logs as $log)
 <tr class="hover:bg-stone-50/50 transition-all">
 <!-- User info -->
 <td class="p-4 pl-6">
 @if($log->user)
 <div class="flex items-center gap-3">
 @if($log->user->avatar)
 <img src="{{ $log->user->avatar_url }}" alt="avatar" class="h-8 w-8 rounded-full object-cover border border-stone-100 flex-shrink-0">
 @else
 <div class="h-8 w-8 rounded-full bg-stone-100 text-stone-500 font-bold flex items-center justify-center border border-stone-200 text-xs flex-shrink-0 select-none">
 {{ strtoupper(substr($log->user->name, 0, 1)) }}
 </div>
 @endif
 <div class="min-w-0">
 <span class="font-bold text-stone-900 block truncate leading-tight">{{ $log->user->name }}</span>
 <span class="text-stone-400 text-xs block truncate">{{ $log->user->email }}</span>
 </div>
 </div>
 @else
 <span class="text-stone-400 italic">System / Unknown</span>
 @endif
 </td>
 <!-- Action Badge -->
 <td class="p-4">
 @php
 $actionClasses = [
 'created' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
 'updated' => 'bg-blue-50 text-blue-700 border-blue-100',
 'deleted' => 'bg-rose-50 text-rose-700 border-rose-100',
 'login' => 'bg-purple-50 text-purple-700 border-purple-100',
 'logout' => 'bg-stone-50 text-stone-600 border-stone-150',
 ];
 $class = $actionClasses[$log->action] ?? 'bg-stone-50 text-stone-600 border-stone-150';
 @endphp
 <span class="px-2.5 py-0.5 border text-xs font-bold rounded-full uppercase tracking-wider {{ $class }}">
 {{ $log->action }}
 </span>
 </td>
 <!-- Subject/Target -->
 <td class="p-4">
 @if($log->subject_type)
 <div class="flex flex-col">
 <span class="font-semibold text-stone-850">{{ class_basename($log->subject_type) }}</span>
 <span class="text-xs text-stone-400">ID: {{ $log->subject_id }}</span>
 </div>
 @else
 <span class="text-stone-400">—</span>
 @endif
 </td>
 <!-- Description & Details -->
 <td class="p-4">
 <div class="flex items-center gap-2">
 <span class="text-stone-800 leading-normal">{{ $log->description }}</span>
 @if($log->properties && count($log->properties) > 0)
 <button @click="selectedLogProperties = {{ json_encode($log->properties) }}" class="p-1 text-stone-400 hover:text-rose-500 rounded-md transition-colors" title="View Change Details">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
 </svg>
 </button>
 @endif
 </div>
 </td>
 <!-- IP & Device -->
 <td class="p-4">
 <div class="flex flex-col text-xs">
 <span class="font-mono text-stone-600 block">{{ $log->ip_address ?? '—' }}</span>
 <span class="text-stone-400 truncate max-w-[150px] block" title="{{ $log->user_agent }}">{{ $log->user_agent ? Str::limit($log->user_agent, 20) : '—' }}</span>
 </div>
 </td>
 <!-- Time -->
 <td class="p-4 pr-6 text-stone-500 whitespace-nowrap text-xs">
 <div class="flex flex-col">
 <span class="font-semibold text-stone-700">{{ $log->created_at->diffForHumans() }}</span>
 <span class="text-stone-400 text-[10px]">{{ $log->created_at->format('M d, Y h:i A') }}</span>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="p-12 text-center text-stone-400">
 <div class="flex flex-col items-center justify-center gap-2">
 <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
 </svg>
 <p class="font-semibold">No activity logs found</p>
 <p class="text-xs">No user logs matches the filter criteria.</p>
 </div>
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Cards View (< md) -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($logs as $log)
 <div class="p-4 space-y-3 hover:bg-stone-50/50 transition-all">
 <!-- User & Action Row -->
 <div class="flex items-center justify-between gap-3">
 <div class="flex items-center gap-3 min-w-0">
 @if($log->user)
 @if($log->user->avatar)
 <img src="{{ $log->user->avatar_url }}" alt="avatar" class="h-9 w-9 rounded-full object-cover border border-stone-100 shrink-0">
 @else
 <div class="h-9 w-9 rounded-full bg-stone-100 text-stone-500 font-bold flex items-center justify-center border border-stone-200 text-xs shrink-0 select-none">
 {{ strtoupper(substr($log->user->name, 0, 1)) }}
 </div>
 @endif
 <div class="min-w-0">
 <span class="font-bold text-stone-900 text-sm block truncate leading-tight">{{ $log->user->name }}</span>
 <span class="text-stone-400 text-xs block truncate">{{ $log->user->email }}</span>
 </div>
 @else
 <div class="h-9 w-9 rounded-full bg-stone-100 text-stone-400 font-bold flex items-center justify-center border border-stone-200 text-xs shrink-0 select-none">
 ?
 </div>
 <div class="min-w-0">
 <span class="text-stone-400 italic text-sm block">System / Unknown</span>
 </div>
 @endif
 </div>
 @php
 $actionClasses = [
 'created' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
 'updated' => 'bg-blue-50 text-blue-700 border-blue-100',
 'deleted' => 'bg-rose-50 text-rose-700 border-rose-100',
 'login' => 'bg-purple-50 text-purple-700 border-purple-100',
 'logout' => 'bg-stone-50 text-stone-600 border-stone-150',
 ];
 $class = $actionClasses[$log->action] ?? 'bg-stone-50 text-stone-600 border-stone-150';
 @endphp
 <span class="px-2.5 py-0.5 border text-[10px] font-bold rounded-full uppercase tracking-wider shrink-0 {{ $class }}">
 {{ $log->action }}
 </span>
 </div>

 <!-- Description -->
 <div class="flex items-start justify-between gap-2 bg-stone-50/80 rounded-xl p-3 border border-stone-150">
 <div class="text-xs text-stone-800 leading-relaxed font-medium">
 {{ $log->description }}
 </div>
 @if($log->properties && count($log->properties) > 0)
 <button @click="selectedLogProperties = {{ json_encode($log->properties) }}" class="p-1.5 text-stone-400 hover:text-rose-500 bg-white rounded-lg border border-stone-200 shrink-0 transition-colors" title="View Change Details">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
 </svg>
 </button>
 @endif
 </div>

 <!-- Extra Info Grid (Target, IP/Device, Time) -->
 <div class="grid grid-cols-2 gap-2 text-xs pt-1">
 <div>
 <span class="text-stone-400 text-[10px] uppercase font-bold block">Target Resource</span>
 @if($log->subject_type)
 <span class="font-semibold text-stone-800">{{ class_basename($log->subject_type) }} <span class="text-stone-400 font-normal">#{{ $log->subject_id }}</span></span>
 @else
 <span class="text-stone-400">—</span>
 @endif
 </div>
 <div>
 <span class="text-stone-400 text-[10px] uppercase font-bold block">Time</span>
 <span class="font-semibold text-stone-700 block">{{ $log->created_at->diffForHumans() }}</span>
 <span class="text-stone-400 text-[10px] block">{{ $log->created_at->format('M d, h:i A') }}</span>
 </div>
 <div class="col-span-2 pt-1 border-t border-stone-100 flex items-center justify-between text-[11px]">
 <span class="font-mono text-stone-600">{{ $log->ip_address ?? 'No IP' }}</span>
 <span class="text-stone-400 truncate max-w-[180px]" title="{{ $log->user_agent }}">{{ $log->user_agent ? Str::limit($log->user_agent, 25) : '—' }}</span>
 </div>
 </div>
 </div>
 @empty
 <div class="p-8 text-center text-stone-400">
 <div class="flex flex-col items-center justify-center gap-2">
 <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
 </svg>
 <p class="font-semibold text-sm">No activity logs found</p>
 <p class="text-xs">No user logs matches the filter criteria.</p>
 </div>
 </div>
 @endforelse
 </div>

 @if($logs->hasPages())
 <div class="p-4 border-t border-stone-100 bg-stone-50/50">
 {{ $logs->links() }}
 </div>
 @endif
 </div>

 <!-- MODAL 1: CLEAR CONFIRMATION -->
 <div x-show="showClearModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 overflow-x-hidden overflow-y-auto outline-none focus:outline-none" x-cloak>
 <div class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm transition-opacity" @click="showClearModal = false"></div>
 <div class="relative w-full max-w-md mx-auto my-auto">
 <div class="relative flex flex-col w-full bg-white border border-stone-200 rounded-2xl shadow-xl outline-none focus:outline-none p-4 sm:p-6">
 <!-- Header -->
 <div class="flex justify-between items-center mb-4">
 <h3 class="text-base sm:text-lg font-bold text-stone-900">Clear Activity Logs</h3>
 <button @click="showClearModal = false" class="p-1 text-stone-400 hover:text-stone-600 rounded-lg">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
 </button>
 </div>
 <!-- Content -->
 <form method="POST" action="{{ route('admin.activities.clear') }}" class="space-y-4">
 @csrf
 <p class="text-xs sm:text-sm text-stone-500">Select which activity logs you want to remove. This action is irreversible.</p>
 
 <div class="space-y-2">
 <label class="flex items-center gap-3 p-3 border border-stone-200 rounded-xl hover:bg-stone-50 cursor-pointer">
 <input type="radio" name="range" value="30" checked class="text-rose-500 focus:ring-rose-500">
 <div>
 <span class="font-bold text-sm text-stone-800 block">Older than 30 Days</span>
 <span class="text-xs text-stone-400">Keep recent logs from the past month</span>
 </div>
 </label>
 <label class="flex items-center gap-3 p-3 border border-stone-200 rounded-xl hover:bg-stone-50 cursor-pointer">
 <input type="radio" name="range" value="90" class="text-rose-500 focus:ring-rose-500">
 <div>
 <span class="font-bold text-sm text-stone-800 block">Older than 90 Days</span>
 <span class="text-xs text-stone-400">Keep recent logs from the past 3 months</span>
 </div>
 </label>
 <label class="flex items-center gap-3 p-3 border border-rose-100 bg-rose-50/20 rounded-xl hover:bg-rose-50/50 cursor-pointer">
 <input type="radio" name="range" value="all" class="text-rose-500 focus:ring-rose-500">
 <div>
 <span class="font-bold text-sm text-rose-800 block">Clear All Logs</span>
 <span class="text-xs text-rose-600/70">Wipe the entire logs database table</span>
 </div>
 </label>
 </div>

 <!-- Footer buttons -->
 <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-4 border-t border-stone-100">
 <button type="button" @click="showClearModal = false" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 border border-stone-200 text-stone-600 rounded-xl text-sm font-semibold hover:bg-stone-50 transition-all">
 Cancel
 </button>
 <button type="submit" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-sm font-semibold transition-all">
 Confirm Clear
 </button>
 </div>
 </form>
 </div>
 </div>
 </div>

 <!-- MODAL 2: CHANGE DETAILS (JSON VIEWER) -->
 <div x-show="selectedLogProperties" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 overflow-x-hidden overflow-y-auto outline-none focus:outline-none" x-cloak>
 <div class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm transition-opacity" @click="selectedLogProperties = null"></div>
 <div class="relative w-full max-w-2xl mx-auto my-auto">
 <div class="relative flex flex-col w-full bg-white border border-stone-200 rounded-2xl shadow-xl outline-none focus:outline-none p-4 sm:p-6">
 <!-- Header -->
 <div class="flex justify-between items-center mb-4">
 <h3 class="text-base sm:text-lg font-bold text-stone-900">Activity Change Details</h3>
 <button @click="selectedLogProperties = null" class="p-1 text-stone-400 hover:text-stone-600 rounded-lg">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
 </button>
 </div>
 <!-- Content -->
 <div class="max-h-[60vh] overflow-y-auto space-y-4">
 <div class="bg-stone-50 rounded-xl border border-stone-150 p-3 sm:p-4 font-mono text-xs overflow-x-auto">
 <template x-if="selectedLogProperties">
 <div class="space-y-4">
 <table class="w-full text-left min-w-[300px]">
 <thead>
 <tr class="border-b border-stone-200 text-stone-400 font-bold uppercase tracking-wider text-[10px]">
 <th class="pb-2 pr-2">Field</th>
 <th class="pb-2 pr-2">Old Value</th>
 <th class="pb-2">New Value</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-150 text-[11px] sm:text-xs">
 <template x-for="(values, field) in selectedLogProperties" :key="field">
 <tr>
 <td class="py-2.5 font-bold text-stone-700 pr-2 align-top" x-text="field"></td>
 <td class="py-2.5 text-rose-600 break-all pr-2 align-top" x-text="values.old !== null ? (typeof values.old === 'object' ? JSON.stringify(values.old) : values.old) : 'NULL'"></td>
 <td class="py-2.5 text-emerald-600 break-all align-top" x-text="values.new !== null ? (typeof values.new === 'object' ? JSON.stringify(values.new) : values.new) : 'NULL'"></td>
 </tr>
 </template>
 </tbody>
 </table>
 </div>
 </template>
 </div>
 </div>
 <!-- Footer -->
 <div class="flex justify-end pt-4 border-t border-stone-100 mt-4">
 <button type="button" @click="selectedLogProperties = null" class="w-full sm:w-auto px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-sm font-semibold transition-all">
 Close
 </button>
 </div>
 </div>
 </div>
 </div>

</div>
@endsection

