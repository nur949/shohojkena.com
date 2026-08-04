@extends('layouts.admin')

@section('title', 'Edit Customer Review')
@section('page_title', 'Edit Review')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center justify-between gap-3 bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-2xs">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-stone-900 tracking-tight">Edit Customer Review</h3>
            <p class="text-xs sm:text-sm text-stone-500">Update reviewer details, avatar photo or rating.</p>
        </div>
        <a href="{{ route('admin.reviews.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold transition-all shrink-0">
            <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"></path></svg>
            <span class="hidden sm:inline">Back to Reviews</span>
            <span class="sm:hidden">Back</span>
        </a>
    </div>

    <form method="POST" action="{{ route('admin.reviews.update', $review->id) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-stone-200/80 p-4 sm:p-6 shadow-2xs space-y-5">
        @csrf
        @method('PUT')

        <!-- Customer Name -->
        <div>
            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Customer Name <span class="text-rose-500">*</span></label>
            <input type="text" name="customer_name" value="{{ old('customer_name', $review->user?->name) }}" required placeholder="e.g. Sanjida Toma" class="w-full h-11 sm:h-10 px-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none">
            @error('customer_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Customer Avatar Preview & Upload -->
        <div class="p-4 bg-stone-50/80 rounded-2xl border border-stone-200/80 space-y-3.5">
            <h4 class="text-xs font-bold text-stone-800 uppercase tracking-wider flex items-center gap-1.5">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path></svg>
                <span>Customer Avatar Photo</span>
            </h4>
            
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4">
                <img src="{{ $review->user?->avatar_url ?? asset('assets/images/testimonial/customer-1.webp') }}" 
                     alt="Current Avatar" 
                     class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md shrink-0"
                     onerror="this.onerror=null; this.src='{{ asset('assets/images/testimonial/customer-1.webp') }}';"
                />
                <div class="flex-1 w-full space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 mb-1">Upload New Avatar Photo</label>
                        <input type="file" name="avatar_file" accept="image/*" class="block w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-200 file:text-stone-700 hover:file:bg-stone-300 transition-all">
                        @error('avatar_file') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-stone-600 mb-1">Or Change Avatar URL</label>
                        <input type="url" name="avatar_url" value="{{ old('avatar_url', $review->user?->avatar) }}" placeholder="https://example.com/avatar.jpg" class="w-full h-10 px-3 text-base sm:text-xs bg-white border border-stone-200 rounded-xl focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none">
                        @error('avatar_url') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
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
                        <option value="{{ $prod->id }}" {{ old('product_id', $review->product_id) == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Rating <span class="text-rose-500">*</span></label>
                <select name="rating" required class="w-full h-11 sm:h-10 px-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none text-amber-600 font-bold">
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ old('rating', $review->rating) == $r ? 'selected' : '' }}>
                            {{ $r }} Stars (@for($i = 1; $i <= $r; $i++)★@endfor)
                        </option>
                    @endfor
                </select>
                @error('rating') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Review Text -->
        <div>
            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Review Content <span class="text-rose-500">*</span></label>
            <textarea name="review" rows="4" required class="w-full p-3.5 text-base sm:text-sm bg-stone-50/70 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none leading-relaxed">{{ old('review', $review->review) }}</textarea>
            @error('review') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Status Checkbox -->
        <div class="flex items-start gap-3 p-3.5 bg-stone-50/70 rounded-xl border border-stone-200/80">
            <input type="checkbox" name="status" id="status" value="1" {{ old('status', $review->status) ? 'checked' : '' }} class="mt-0.5 w-4 h-4 text-rose-500 rounded border-stone-300 focus:ring-rose-500">
            <label for="status" class="text-xs sm:text-sm font-medium text-stone-800 cursor-pointer select-none leading-snug">
                Publish on Home Page (#BEAUTYBFF SPEAKS review section)
            </label>
        </div>

        <!-- Submit Action Buttons -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.reviews.index') }}" class="h-11 sm:h-10 px-5 inline-flex items-center justify-center rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs sm:text-sm font-semibold transition-all">
                Cancel
            </a>
            <button type="submit" class="h-11 sm:h-10 px-6 inline-flex items-center justify-center rounded-xl bg-rose-500 hover:bg-rose-600 active:scale-[0.98] text-white text-xs sm:text-sm font-semibold transition-all shadow-sm shadow-rose-200">
                Update Review
            </button>
        </div>
    </form>
</div>
@endsection

