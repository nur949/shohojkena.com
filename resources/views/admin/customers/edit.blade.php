@extends('layouts.admin')

@section('title', 'Edit Customer')
@section('page_title', 'Edit Customer: ' . $customer->name)

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.customers.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Customers
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-2xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-lg font-bold text-stone-800">Edit Customer Information</h2>
 <p class="text-sm text-stone-500">Update account info, address, or reset password.</p>
 </div>

 <form method="POST" action="{{ route('admin.customers.update', $customer->id) }}" class="p-4 sm:p-6 space-y-4">
 @csrf
 @method('PUT')

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div>
 <label class="label">Full Name *</label>
 <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="input" placeholder="e.g. John Doe" required>
 </div>
 <div>
 <label class="label">Email Address *</label>
 <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="input" placeholder="e.g. john@example.com" required>
 </div>
 <div>
 <label class="label">Phone Number</label>
 <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="input" placeholder="e.g. 017XXXXXXXX">
 </div>
 <div>
 <label class="label">City</label>
 <input type="text" name="city" value="{{ old('city', $customer->city) }}" class="input" placeholder="e.g. Dhaka">
 </div>
 <div class="md:col-span-2">
 <label class="label">Full Address</label>
 <textarea name="address" rows="3" class="input" placeholder="House, Street, Area, etc.">{{ old('address', $customer->address) }}</textarea>
 </div>
 <div>
 <label class="label">Postcode</label>
 <input type="text" name="postcode" value="{{ old('postcode', $customer->postcode) }}" class="input" placeholder="e.g. 1212">
 </div>
 <div>
 <label class="label">Account Status</label>
 <label class="flex items-center gap-2 mt-2 cursor-pointer">
 <input type="checkbox" name="status" value="1" @checked($customer->status) class="text-rose-500 focus:ring-rose-400 rounded">
 <span class="text-sm text-stone-600 font-medium">Active (Can log in)</span>
 </label>
 </div>
 <div class="md:col-span-2 border-t border-stone-100 pt-4 mt-2">
 <h3 class="text-sm font-bold text-stone-700 uppercase tracking-wider mb-2">Reset Password (Leave blank to keep current)</h3>
 </div>
 <div>
 <label class="label">New Password</label>
 <input type="password" name="password" class="input" placeholder="Minimum 8 characters">
 </div>
 <div>
 <label class="label">Confirm New Password</label>
 <input type="password" name="password_confirmation" class="input" placeholder="Re-enter new password">
 </div>
 </div>

 <div class="border-t border-stone-100 pt-6 flex flex-col sm:flex-row sm:justify-end gap-2.5">
 <a href="{{ route('admin.customers.index') }}" class="btn btn-outline w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary px-8 w-full sm:w-auto">Save Changes</button>
 </div>
 </form>
</div>
@endsection
