@extends('layouts.admin')

@section('title', 'Add User')
@section('page_title', 'Create User / Staff Account')

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Users Directory
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-4xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-lg font-bold text-stone-800">Add New User Account</h2>
 <p class="text-sm text-stone-500">Create a user account with specific role, access level and details.</p>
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

 <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-6">
 @csrf

 <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
 <!-- Left Side: Profile Picture Upload -->
 <div class="md:col-span-1 flex flex-col items-center justify-center p-6 border-2 border-dashed border-stone-250 rounded-2xl bg-stone-50/50">
 <label class="block text-xs font-bold text-stone-500 uppercase mb-4 text-center">Avatar Profile Picture</label>
 
 <div class="relative w-32 h-32 mb-4 group cursor-pointer">
 <img id="avatar-preview" src="https://www.gravatar.com/avatar/00000000000000000000000000000000?d=mp&s=128" alt="Profile Preview" class="w-full h-full rounded-full object-cover border-2 border-stone-200 shadow-sm">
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
 <input type="text" name="name" value="{{ old('name') }}" class="input" placeholder="e.g. John Doe" required>
 </div>

 <div>
 <label class="label">Email Address *</label>
 <input type="email" name="email" value="{{ old('email') }}" class="input" placeholder="e.g. john@example.com" required>
 </div>

 <div>
 <label class="label">Phone Number</label>
 <input type="text" name="phone" value="{{ old('phone') }}" class="input" placeholder="e.g. 017XXXXXXXX">
 </div>

 <div>
 <label class="label">System Role *</label>
 <select name="role" class="input" required>
 @foreach($roles as $key => $label)
 <option value="{{ $key }}" {{ old('role') === $key ? 'selected' : ($key === 'customer' ? 'selected' : '') }}>{{ $label }}</option>
 @endforeach
 </select>
 </div>

 <div>
 <label class="label">Account Access</label>
 <label class="flex items-center gap-2 mt-2.5 cursor-pointer select-none">
 <input type="checkbox" name="status" value="1" {{ old('status', '1') == '1' ? 'checked' : '' }} class="text-rose-500 focus:ring-rose-400 rounded">
 <span class="text-sm text-stone-600 font-semibold">Active (Allow login)</span>
 </label>
 </div>

 <div>
 <label class="label">Password *</label>
 <input type="password" name="password" class="input" placeholder="At least 8 characters" required>
 </div>

 <div>
 <label class="label">Confirm Password *</label>
 <input type="password" name="password_confirmation" class="input" placeholder="Re-enter password" required>
 </div>
 </div>
 </div>

 <!-- Address Section Divider -->
 <div class="border-t border-stone-100 pt-6">
 <h3 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-4">Location / Address Details</h3>
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
 <div class="sm:col-span-2">
 <label class="label">Street Address</label>
 <input type="text" name="address" value="{{ old('address') }}" class="input" placeholder="House, Road, Block, Area info">
 </div>
 <div>
 <label class="label">City</label>
 <input type="text" name="city" value="{{ old('city') }}" class="input" placeholder="e.g. Dhaka">
 </div>
 <div>
 <label class="label">Postcode / ZIP</label>
 <input type="text" name="postcode" value="{{ old('postcode') }}" class="input" placeholder="e.g. 1212">
 </div>
 </div>
 </div>

 <!-- Submit & Control Area -->
 <div class="border-t border-stone-100 pt-6 flex flex-col sm:flex-row sm:justify-end gap-2.5">
 <a href="{{ route('admin.users.index') }}" class="btn btn-outline w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary px-8 w-full sm:w-auto">Create Account</button>
 </div>
 </form>
</div>

@push('scripts')
<script>
 document.getElementById('avatar-input').addEventListener('change', function(e) {
 if (e.target.files && e.target.files[0]) {
 const reader = new FileReader();
 reader.onload = function(e) {
 document.getElementById('avatar-preview').src = e.target.result;
 };
 reader.readAsDataURL(e.target.files[0]);
 }
 });
</script>
@endpush
@endsection
