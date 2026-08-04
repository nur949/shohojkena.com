@extends('layouts.admin')

@section('title', 'Edit User')
@section('page_title', 'Modify User Account')

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Users Directory
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-4xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
 <div>
 <h2 class="text-lg font-bold text-stone-850">Edit User Account: {{ $user->name }}</h2>
 <p class="text-sm text-stone-500">Update account credentials, system access, or change location settings.</p>
 </div>
 <div>
 @if($user->id === $currentUser->id)
 <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded bg-stone-100 border border-stone-200 text-stone-600 text-xs font-semibold">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
 Your Profile
 </span>
 @endif
 </div>
 </div>

 @if ($errors->any())
 <div class="p-4 mx-4 sm:mx-6 mt-6 bg-rose-50 border-l-4 border-rose-500 text-rose-700 rounded text-sm">
 <p class="font-bold mb-1">Please fix the following validation errors:</p>
 <ul class="list-disc pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form method="POST" action="{{ route('admin.users.update', $user->id) }}" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-6">
 @csrf
 @method('PUT')

 <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
 <!-- Left Side: Profile Picture Upload -->
 <div class="md:col-span-1 flex flex-col items-center justify-center p-6 border-2 border-dashed border-stone-250 rounded-2xl bg-stone-50/50">
 <label class="block text-xs font-bold text-stone-500 uppercase mb-4 text-center">Avatar Profile Picture</label>
 
 <div class="relative w-32 h-32 mb-4 group cursor-pointer">
 <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover border-2 border-stone-200 shadow-sm">
 <div class="absolute inset-0 bg-stone-900/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
 <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><circle cx="12" cy="13" r="3"></circle></svg>
 </div>
 <input type="file" id="avatar-input" name="avatar" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
 </div>
 
 <span class="text-[11px] text-stone-400 text-center leading-normal">
 Supported: JPG, PNG, WEBP. Max 2MB. Image will be auto-optimized.
 </span>
 </div>

 <!-- Right Side: Account Input Fields -->
 <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div class="sm:col-span-2">
 <label class="label">Full Name *</label>
 <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input" placeholder="e.g. John Doe" required>
 </div>

 <div>
 <label class="label">Email Address *</label>
 <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input" placeholder="e.g. john@example.com" required>
 </div>

 <div>
 <label class="label">Phone Number</label>
 <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input" placeholder="e.g. 017XXXXXXXX">
 </div>

 <div>
 <label class="label">System Role *</label>
 @if($user->id === $currentUser->id)
 <select name="role" class="input bg-stone-50 border-stone-200 text-stone-500 cursor-not-allowed select-none" readonly>
 <option value="{{ $user->role }}" selected>{{ $roles[$user->role] ?? $user->role }}</option>
 </select>
 <input type="hidden" name="role" value="{{ $user->role }}">
 <p class="text-[10px] text-stone-400 mt-1 pl-1">You cannot modify your own system role to prevent lockout.</p>
 @else
 <select name="role" class="input" required>
 @foreach($roles as $key => $label)
 <option value="{{ $key }}" {{ old('role', $user->role) === $key ? 'selected' : '' }}>{{ $label }}</option>
 @endforeach
 </select>
 @endif
 </div>

 <div>
 <label class="label">Account Access</label>
 @if($user->id === $currentUser->id)
 <label class="flex items-center gap-2 mt-3 cursor-not-allowed select-none opacity-50">
 <input type="checkbox" name="status" value="1" checked disabled class="text-rose-500 rounded">
 <span class="text-sm text-stone-600 font-semibold">Active Status (Locked for self editing)</span>
 </label>
 @else
 <label class="flex items-center gap-2 mt-3 cursor-pointer select-none">
 <input type="checkbox" name="status" value="1" {{ old('status', $user->status ? '1' : '0') == '1' ? 'checked' : '' }} class="text-rose-500 focus:ring-rose-400 rounded">
 <span class="text-sm text-stone-600 font-semibold">Active (Allow login)</span>
 </label>
 @endif
 </div>

 <!-- Password Settings Card Container -->
 <div class="sm:col-span-2 mt-2 p-4 border border-rose-100 bg-rose-50/20 rounded-xl">
 <p class="text-xs font-bold text-rose-600 uppercase tracking-wide mb-2">Reset / Change Password</p>
 <p class="text-xs text-stone-400 mb-3 -mt-1">Leave password fields blank if you do not wish to change credentials.</p>
 
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div>
 <label class="label text-xs">New Password</label>
 <input type="password" name="password" class="input" placeholder="Minimum 8 characters">
 </div>
 <div>
 <label class="label text-xs">Confirm New Password</label>
 <input type="password" name="password_confirmation" class="input" placeholder="Re-type password">
 </div>
 </div>
 </div>
 </div>
 </div>

 <!-- Address Section Divider -->
 <div class="border-t border-stone-100 pt-6">
 <h3 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-4">Location / Address Details</h3>
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
 <div class="sm:col-span-2">
 <label class="label">Street Address</label>
 <input type="text" name="address" value="{{ old('address', $user->address) }}" class="input" placeholder="House, Road, Block, Area info">
 </div>
 <div>
 <label class="label">City</label>
 <input type="text" name="city" value="{{ old('city', $user->city) }}" class="input" placeholder="e.g. Dhaka">
 </div>
 <div>
 <label class="label">Postcode / ZIP</label>
 <input type="text" name="postcode" value="{{ old('postcode', $user->postcode) }}" class="input" placeholder="e.g. 1212">
 </div>
 </div>
 </div>

 <!-- Submit & Control Area -->
 <div class="border-t border-stone-100 pt-6 flex flex-col sm:flex-row sm:justify-end gap-2.5">
 <a href="{{ route('admin.users.index') }}" class="btn btn-outline w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary px-8 w-full sm:w-auto">Save Changes</button>
 </div>
 </form>
</div>
@endsection
