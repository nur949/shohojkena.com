@extends('layouts.admin')

@section('title', 'Add Customer Review')
@section('page_title', 'Add Customer Review')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center justify-between gap-3 bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-2xs">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-stone-900 tracking-tight">Add Customer Review</h3>
            <p class="text-xs sm:text-sm text-stone-500">Create custom customer reviews with avatar photos.</p>
        </div>
        <a href="{{ route('admin.reviews.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold transition-all shrink-0">
            <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"></path></svg>
            <span class="hidden sm:inline">Back to Reviews</span>
            <span class="sm:hidden">Back</span>
        </a>
    </div>

    <form method="POST" action="{{ route('admin.reviews.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-stone-200/80 p-4 sm:p-6 shadow-2xs space-y-5">
        @csrf

        <!-- Customer Name & Email -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Customer Name <span class="text-rose-500">*</span></label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="e.g. Sanjida Toma" class="w-full h-11 sm:h-10 px-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none">
                @error('customer_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Customer Email (Optional)</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="e.g. customer@example.com" class="w-full h-11 sm:h-10 px-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none">
                @error('customer_email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Customer Avatar Upload / URL -->
        <div class="p-4 bg-stone-50/80 rounded-2xl border border-stone-200/80 space-y-3.5">
            <h4 class="text-xs font-bold text-stone-800 uppercase tracking-wider flex items-center gap-1.5">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path></svg>
                <span>Customer Avatar Photo</span>
            </h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-stone-600 mb-1">Upload Photo File</label>
                    <input type="file" name="avatar_file" accept="image/*" class="block w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300 transition-all">
                    <p class="text-[11px] text-stone-400 mt-1">JPG, PNG, WEBP max 5MB</p>
                    @error('avatar_file') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-stone-600 mb-1">Or Direct Image URL</label>
                    <input type="url" name="avatar_url" value="{{ old('avatar_url') }}" placeholder="https://example.com/avatar.jpg" class="w-full h-10 px-3 text-base sm:text-xs bg-white border border-stone-200 rounded-xl focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none">
                    @error('avatar_url') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Product Selection & Rating -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Select Product <span class="text-rose-500">*</span></label>
                <select name="product_id" required class="w-full h-11 sm:h-10 px-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none text-stone-800 font-medium">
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
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Rating <span class="text-rose-500">*</span></label>
                <select name="rating" required class="w-full h-11 sm:h-10 px-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none text-amber-600 font-bold">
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
            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Review Content <span class="text-rose-500">*</span></label>
            <textarea name="review" rows="4" required placeholder="Write the customer's testimonial review here..." class="w-full p-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none leading-relaxed">{{ old('review') }}</textarea>
            @error('review') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Status Checkbox -->
        <div class="flex items-start gap-3 p-3.5 bg-stone-50/70 rounded-xl border border-stone-200/80">
            <input type="checkbox" name="status" id="status" value="1" {{ old('status', '1') ? 'checked' : '' }} class="mt-0.5 w-4 h-4 text-rose-500 rounded border-stone-300 focus:ring-rose-500">
            <label for="status" class="text-xs sm:text-sm font-medium text-stone-800 cursor-pointer select-none leading-snug">
                Publish immediately on Home Page (#BEAUTYBFF SPEAKS review section)
            </label>
        </div>

        <!-- Submit Action Buttons -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.reviews.index') }}" class="h-11 sm:h-10 px-5 inline-flex items-center justify-center rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs sm:text-sm font-semibold transition-all">
                Cancel
            </a>
            <button type="submit" class="h-11 sm:h-10 px-6 inline-flex items-center justify-center rounded-xl bg-rose-500 hover:bg-rose-600 active:scale-[0.98] text-white text-xs sm:text-sm font-semibold transition-all shadow-sm shadow-rose-200">
                Save Review
            </button>
        </div>
    </form>
</div>
@endsection

