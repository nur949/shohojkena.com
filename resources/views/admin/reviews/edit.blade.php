@extends('layouts.admin')

@section('title', 'Edit Customer Review')
@section('page_title', 'Edit Review')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-bold text-stone-900">Edit Customer Review</h3>
            <p class="text-xs sm:text-sm text-stone-500">Update reviewer details, avatar photo, rating or product recommendation.</p>
        </div>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost btn-sm">← Back to Reviews</a>
    </div>

    <form method="POST" action="{{ route('admin.reviews.update', $review->id) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        <!-- Customer Name -->
        <div>
            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Customer Full Name <span class="text-rose-500">*</span></label>
            <input type="text" name="customer_name" value="{{ old('customer_name', $review->user?->name) }}" required placeholder="e.g. Sanjida Toma" class="input input-bordered w-full text-sm">
            @error('customer_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Customer Avatar Preview & Upload -->
        <div class="p-4 bg-stone-50 rounded-xl border border-stone-200/80 space-y-4">
            <h4 class="text-xs font-extrabold text-stone-800 uppercase tracking-wider">Customer Profile Picture / Avatar</h4>
            
            <div class="flex items-center gap-4">
                <img src="{{ $review->user?->avatar_url ?? asset('assets/images/testimonial/customer-1.webp') }}" 
                     alt="Current Avatar" 
                     class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md shrink-0"
                     onerror="this.onerror=null; this.src='{{ asset('assets/images/testimonial/customer-1.webp') }}';"
                />
                <div class="flex-1 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Upload New Avatar Photo</label>
                        <input type="file" name="avatar_file" accept="image/*" class="file-input file-input-bordered w-full text-xs">
                        @error('avatar_file') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Or Change Avatar URL</label>
                        <input type="url" name="avatar_url" value="{{ old('avatar_url', $review->user?->avatar) }}" placeholder="https://example.com/avatar.jpg" class="input input-bordered w-full text-xs">
                        @error('avatar_url') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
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
                        <option value="{{ $prod->id }}" {{ old('product_id', $review->product_id) == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Rating Stars <span class="text-rose-500">*</span></label>
                <select name="rating" required class="select select-bordered w-full text-sm">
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
            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Review Content <span class="text-rose-500">*</span></label>
            <textarea name="review" rows="4" required class="textarea textarea-bordered w-full text-sm leading-relaxed">{{ old('review', $review->review) }}</textarea>
            @error('review') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Status Checkbox -->
        <div class="flex items-center gap-2 pt-2 border-t border-stone-150">
            <input type="checkbox" name="status" id="status" value="1" {{ old('status', $review->status) ? 'checked' : '' }} class="checkbox checkbox-primary checkbox-sm">
            <label for="status" class="text-sm font-semibold text-stone-800 cursor-pointer">
                Approved & Published on Home Page (#BEAUTYBFF SPEAKS)
            </label>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Review</button>
        </div>
    </form>
</div>
@endsection
