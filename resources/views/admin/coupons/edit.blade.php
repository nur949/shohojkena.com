@extends('layouts.admin')

@section('title', 'Edit Coupon')
@section('page_title', 'Edit Coupon: ' . $coupon->code)

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-sm font-bold text-stone-700 uppercase tracking-wider">Modify Coupon Configuration</h2>
 </div>

 <form method="POST" action="{{ route('admin.coupons.update', $coupon->id) }}" class="p-4 sm:p-6 space-y-4">
 @csrf
 @method('PUT')

 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div>
 <label class="label">Coupon Code (Uppercase)</label>
 <input type="text" name="code" value="{{ old('code', $coupon->code) }}" class="input font-mono uppercase" required>
 </div>
 <div>
 <label class="label">Discount Type</label>
 <select name="type" class="input" required>
 <option value="percent" {{ old('type', $coupon->type) === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
 <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed Amount ({{ getSetting('currency_symbol', '$') }})</option>
 </select>
 </div>
 </div>

 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div>
 <label class="label">Discount Value</label>
 <input type="number" name="value" step="0.01" value="{{ old('value', $coupon->value) }}" class="input" required>
 </div>
 <div>
 <label class="label">Min Order Amount ({{ getSetting('currency_symbol', '$') }})</label>
 <input type="number" name="min_order_amount" step="0.01" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" class="input">
 </div>
 </div>

 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div>
 <label class="label">Max Uses Limit</label>
 <input type="number" name="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}" class="input">
 </div>
 <div>
 <label class="label">Expiry Date</label>
 <input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at ? \Carbon\Carbon::parse($coupon->expires_at)->format('Y-m-d') : '') }}" class="input">
 </div>
 </div>

 <div class="flex items-center gap-2 pt-2">
 <input type="checkbox" name="status" id="status" class="rounded text-rose-500 focus:ring-rose-450 border-stone-300 w-4 h-4" value="1" {{ old('status', $coupon->status) ? 'checked' : '' }}>
 <label for="status" class="text-sm font-semibold text-stone-700 select-none">Active (Can be applied)</label>
 </div>

 <div class="border-t border-stone-100 pt-4 flex flex-col sm:flex-row sm:justify-end gap-2">
 <a href="{{ route('admin.coupons.index') }}" class="btn btn-ghost w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary w-full sm:w-auto">Save Changes</button>
 </div>
 </form>
</div>
@endsection
