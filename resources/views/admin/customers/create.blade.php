@extends('layouts.admin')

@section('title', 'Add Customer')
@section('page_title', 'Create Customer Account')

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.customers.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Customers
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-2xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-lg font-bold text-stone-800">Add New Customer Account</h2>
 <p class="text-sm text-stone-500">Create a user account for a customer manually.</p>
 </div>

 <form method="POST" action="{{ route('admin.customers.store') }}" class="p-4 sm:p-6 space-y-4">
 @csrf

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div>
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
 <label class="label">City</label>
 <input type="text" name="city" value="{{ old('city') }}" class="input" placeholder="e.g. Dhaka">
 </div>
 <div class="md:col-span-2">
 <label class="label">Full Address</label>
 <textarea name="address" rows="3" class="input" placeholder="House, Street, Area, etc.">{{ old('address') }}</textarea>
 </div>
 <div>
 <label class="label">Postcode</label>
 <input type="text" name="postcode" value="{{ old('postcode') }}" class="input" placeholder="e.g. 1212">
 </div>
 <div>
 <label class="label">Account Status</label>
 <label class="flex items-center gap-2 mt-2 cursor-pointer">
 <input type="checkbox" name="status" value="1" checked class="text-rose-500 focus:ring-rose-400 rounded">
 <span class="text-sm text-stone-600 font-medium">Active (Can log in)</span>
 </label>
 </div>
 <div>
 <label class="label">Password *</label>
 <input type="password" name="password" class="input" placeholder="Minimum 8 characters" required>
 </div>
 <div>
 <label class="label">Confirm Password *</label>
 <input type="password" name="password_confirmation" class="input" placeholder="Re-enter password" required>
 </div>
 </div>

 <div class="border-t border-stone-100 pt-6 flex flex-col sm:flex-row sm:justify-end gap-2.5">
 <a href="{{ route('admin.customers.index') }}" class="btn btn-outline w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary px-8 w-full sm:w-auto">Create Customer</button>
 </div>
 </form>
</div>
@endsection
