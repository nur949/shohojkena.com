@extends('layouts.admin')

@section('title', 'Add New Customer Review')
@section('page_title', 'Add Customer Review')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-bold text-stone-900">Add Customer Review</h3>
            <p class="text-xs sm:text-sm text-stone-500">Add authentic customer reviews with custom profile avatars and linked products.</p>
        </div>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost btn-sm">← Back to Reviews</a>
    </div>

    <form method="POST" action="{{ route('admin.reviews.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-xs space-y-6">
        @csrf

        <!-- Customer Name & Email -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Customer Full Name <span class="text-rose-500">*</span></label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="e.g. Sanjida Toma" class="input input-bordered w-full text-sm">
                @error('customer_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Customer Email (Optional)</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="e.g. customer@example.com" class="input input-bordered w-full text-sm">
                @error('customer_email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Customer Avatar Upload / URL -->
        <div class="p-4 bg-stone-50 rounded-xl border border-stone-200/80 space-y-4">
            <h4 class="text-xs font-extrabold text-stone-800 uppercase tracking-wider">Customer Profile Picture / Avatar</h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Upload Photo File</label>
                    <input type="file" name="avatar_file" accept="image/*" class="file-input file-input-bordered w-full text-xs">
                    <p class="text-[11px] text-stone-400 mt-1">Supports JPG, PNG, WEBP max 5MB</p>
                    @error('avatar_file') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Or Image URL</label>
                    <input type="url" name="avatar_url" value="{{ old('avatar_url') }}" placeholder="https://example.com/avatar.jpg" class="input input-bordered w-full text-xs">
                    @error('avatar_url') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Product Selection & Rating -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Select Product <span class="text-rose-500">*</span></label>
                <select name="product_id" required class="select select-bordered w-full text-sm">
                    <option value="">-- Choose a Product --</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ old('product_id') == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Rating Stars <span class="text-rose-500">*</span></label>
                <select name="rating" required class="select select-bordered w-full text-sm">
                    <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>5 Stars (★★★★★)</option>
                    <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 Stars (★★★★☆)</option>
                    <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 Stars (★★★☆☆)</option>
                    <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 Stars (★★☆☆☆)</option>
                    <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 Star (★☆☆☆☆)</option>
                </select>
                @error('rating') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Review Text -->
        <div>
            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Review Content <span class="text-rose-500">*</span></label>
            <textarea name="review" rows="4" required placeholder="Write the customer's testimonial review here..." class="textarea textarea-bordered w-full text-sm leading-relaxed">{{ old('review') }}</textarea>
            @error('review') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Status Checkbox -->
        <div class="flex items-center gap-2 pt-2 border-t border-stone-150">
            <input type="checkbox" name="status" id="status" value="1" {{ old('status', '1') ? 'checked' : '' }} class="checkbox checkbox-primary checkbox-sm">
            <label for="status" class="text-sm font-semibold text-stone-800 cursor-pointer">
                Approve & Publish Immediately on Home Page (#BEAUTYBFF SPEAKS)
            </label>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Review</button>
        </div>
    </form>
</div>
@endsection
