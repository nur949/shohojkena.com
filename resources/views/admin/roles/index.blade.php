@extends('layouts.admin')

@section('title', 'Roles & Permissions')
@section('page_title', 'Access Control Matrix')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
 <p class="text-xs sm:text-sm text-stone-500">Configure role-based access control by toggling module permissions for each system role.</p>
 <div class="flex items-center gap-4 text-xs shrink-0">
 <div class="flex items-center gap-1.5">
 <span class="w-3.5 h-3.5 rounded-md bg-rose-500 inline-block"></span>
 <span class="font-semibold text-stone-600">Active</span>
 </div>
 <div class="flex items-center gap-1.5">
 <span class="w-3.5 h-3.5 rounded-md border border-stone-200 bg-white inline-block"></span>
 <span class="font-semibold text-stone-600">No Access</span>
 </div>
 </div>
</div>

<!-- Access Matrix Card -->
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop Matrix Table View -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6 min-w-[280px] sticky left-0 bg-stone-50 z-20 border-r border-stone-200/60">Modules & Permissions</th>
 @foreach($roles as $roleKey => $roleLabel)
 <th class="p-4 text-center min-w-[120px]">
 <div class="flex flex-col items-center justify-center gap-1">
 <span class="text-stone-900 font-bold text-sm">{{ $roleLabel }}</span>
 @php
 $roleBadges = [
 'super_admin' => 'bg-rose-50 text-rose-600 border-rose-100',
 'admin' => 'bg-blue-50 text-blue-600 border-blue-100',
 'manager' => 'bg-amber-50 text-amber-600 border-amber-100',
 ];
 $badgeClass = $roleBadges[$roleKey] ?? 'bg-stone-100 text-stone-600 border-stone-200';
 @endphp
 <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold uppercase border {{ $badgeClass }}">
 {{ $roleKey }}
 </span>
 </div>
 </th>
 @endforeach
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @foreach($permissions as $moduleName => $modulePermissions)
 <!-- Module Group Header Row -->
 <tr class="bg-stone-50/30">
 <td colspan="{{ count($roles) + 1 }}" class="p-3 pl-6 font-bold text-xs text-stone-400 uppercase tracking-wider select-none border-y border-stone-100 sticky left-0 bg-stone-50/90 backdrop-blur-xs z-10">
 {{ $moduleName }} Module
 </td>
 </tr>
 
 @foreach($modulePermissions as $permission)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <!-- Permission Label -->
 <td class="p-4 pl-6 sm:pl-8 sticky left-0 bg-white z-10 border-r border-stone-100">
 <p class="font-bold text-stone-900 text-xs sm:text-sm">{{ $permission->label }}</p>
 <p class="text-[10px] sm:text-xs text-stone-400 font-mono">permission: {{ $permission->name }}</p>
 </td>
 
 <!-- Role Checkbox Buttons -->
 @foreach($roles as $roleKey => $roleLabel)
 <td class="p-4 text-center">
 @php
 $hasPerm = in_array($permission->id, $rolePermissions[$roleKey] ?? []);
 $isSuperAdmin = $roleKey === 'super_admin';
 @endphp
 
 <div class="flex items-center justify-center">
 @if($isSuperAdmin)
 <!-- Super Admin: Read-only checkmark -->
 <button type="button" 
 disabled 
 class="w-6 h-6 rounded-lg bg-rose-500 border border-rose-500 text-white flex items-center justify-center opacity-60 cursor-not-allowed" 
 title="Always enabled for Super Admin">
 <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
 <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
 </svg>
 </button>
 @else
 <!-- Toggleable checkmark button -->
 <button type="button" 
 onclick="togglePermission('{{ $roleKey }}', {{ $permission->id }}, this)"
 class="w-6 h-6 rounded-lg flex items-center justify-center transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-rose-500/50 {{ $hasPerm ? 'bg-rose-500 border border-rose-500 text-white' : 'bg-white border-2 border-stone-200 text-transparent hover:border-stone-300' }}" 
 role="checkbox" 
 aria-checked="{{ $hasPerm ? 'true' : 'false' }}">
 <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
 <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
 </svg>
 </button>
 @endif
 </div>
 </td>
 @endforeach
 </tr>
 @endforeach
 @endforeach
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Module Cards View -->
 <div class="md:hidden divide-y divide-stone-100">
 @foreach($permissions as $moduleName => $modulePermissions)
 <div class="p-4 space-y-4">
 <div class="flex items-center gap-2 pb-2 border-b border-stone-100">
 <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
 <h3 class="font-bold text-stone-900 text-sm uppercase tracking-wider">{{ $moduleName }} Module</h3>
 </div>

 <div class="space-y-3">
 @foreach($modulePermissions as $permission)
 <div class="bg-stone-50 rounded-xl p-3 border border-stone-150 space-y-2.5">
 <div>
 <p class="font-bold text-stone-900 text-xs">{{ $permission->label }}</p>
 <p class="text-[10px] text-stone-400 font-mono">{{ $permission->name }}</p>
 </div>

 <div class="grid grid-cols-3 gap-2 pt-2 border-t border-stone-200/60">
 @foreach($roles as $roleKey => $roleLabel)
 @php
 $hasPerm = in_array($permission->id, $rolePermissions[$roleKey] ?? []);
 $isSuperAdmin = $roleKey === 'super_admin';
 @endphp
 <div class="flex flex-col items-center gap-1 bg-white p-2 rounded-lg border border-stone-100">
 <span class="text-[10px] font-bold text-stone-500 truncate w-full text-center">{{ $roleLabel }}</span>
 @if($isSuperAdmin)
 <span class="w-5 h-5 rounded bg-rose-500 text-white flex items-center justify-center opacity-60">
 <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
 </span>
 @else
 <button type="button" 
 onclick="togglePermission('{{ $roleKey }}', {{ $permission->id }}, this)"
 class="w-5 h-5 rounded flex items-center justify-center transition-all duration-200 focus:outline-none {{ $hasPerm ? 'bg-rose-500 border border-rose-500 text-white' : 'bg-white border border-stone-300 text-transparent' }}" 
 role="checkbox" 
 aria-checked="{{ $hasPerm ? 'true' : 'false' }}">
 <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
 </button>
 @endif
 </div>
 @endforeach
 </div>
 </div>
 @endforeach
 </div>
 </div>
 @endforeach
 </div>
</div>

@push('scripts')
<script>
 function togglePermission(role, permissionId, button) {
 const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 
 button.style.opacity = '0.5';
 button.disabled = true;

 fetch("{{ route('admin.roles.permissions.toggle') }}", {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': csrfToken,
 'Accept': 'application/json'
 },
 body: JSON.stringify({
 role: role,
 permission_id: permissionId
 })
 })
 .then(response => response.json())
 .then(data => {
 button.style.opacity = '1';
 button.disabled = false;

 if (data.success) {
 if (data.active) {
 button.className = "w-6 h-6 rounded-lg flex items-center justify-center transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-rose-500/50 bg-rose-500 border border-rose-500 text-white";
 } else {
 button.className = "w-6 h-6 rounded-lg flex items-center justify-center transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-rose-500/50 bg-white border-2 border-stone-200 text-transparent hover:border-stone-300";
 }
 
 if (window.flash) {
 window.flash(data.message, 'success');
 }
 } else {
 alert(data.message || 'An error occurred.');
 }
 })
 .catch(error => {
 button.style.opacity = '1';
 button.disabled = false;
 console.error('Error:', error);
 alert('An error occurred while toggling the permission.');
 });
 }
</script>
@endpush
@endsection
