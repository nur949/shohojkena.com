@extends('layouts.admin')

@section('title', 'Customer Reviews Management')
@section('page_title', 'Customer Reviews')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
    <div>
        <h3 class="text-lg font-bold text-stone-900">Manage Product & Customer Reviews</h3>
        <p class="text-xs sm:text-sm text-stone-500">Approve, edit, delete, or manually add authentic customer reviews with custom avatars.</p>
    </div>
    <a href="{{ route('admin.reviews.create') }}" class="btn btn-primary btn-sm flex items-center gap-1.5 whitespace-nowrap">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
        Add New Review
    </a>
</div>

<!-- Filters Bar -->
<div class="bg-white rounded-2xl border border-stone-200/60 p-4 mb-6 shadow-xs">
    <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer, product or text..." class="input input-bordered w-full text-xs sm:text-sm">
        </div>
        <div>
            <select name="status" class="select select-bordered w-full text-xs sm:text-sm">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Approved / Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Pending / Inactive</option>
            </select>
        </div>
        <div>
            <select name="rating" class="select select-bordered w-full text-xs sm:text-sm">
                <option value="">All Ratings</option>
                @for($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}" {{ request('rating') == $r ? 'selected' : '' }}>{{ $r }} Stars (★)</option>
                @endfor
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-neutral btn-sm flex-1">Filter</button>
            @if(request()->anyFilled(['search', 'status', 'rating']))
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
    <!-- Desktop Table View -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
                    <th class="p-4 pl-6">Customer</th>
                    <th class="p-4">Product</th>
                    <th class="p-4">Rating</th>
                    <th class="p-4">Review Text</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 pr-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
                @forelse($reviews as $review)
                <tr class="hover:bg-stone-50/50 transition-colors">
                    <td class="p-4 pl-6 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <img src="{{ $review->user?->avatar_url ?? asset('assets/images/testimonial/customer-1.webp') }}" 
                                 alt="{{ $review->user?->name }}" 
                                 class="w-10 h-10 rounded-full object-cover border border-stone-200 shadow-xs"
                                 onerror="this.onerror=null; this.src='{{ asset('assets/images/testimonial/customer-1.webp') }}';"
                            />
                            <div>
                                <p class="font-bold text-stone-900 leading-snug">{{ $review->user?->name ?? 'Anonymous User' }}</p>
                                <p class="text-xs text-stone-400 font-mono">{{ $review->user?->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 whitespace-nowrap">
                        @if($review->product)
                            <a href="{{ route('product.show', $review->product->slug) }}" target="_blank" class="font-semibold text-rose-600 hover:underline max-w-[200px] truncate block" title="{{ $review->product->name }}">
                                {{ $review->product->name }}
                            </a>
                        @else
                            <span class="text-stone-400 italic">No Product</span>
                        @endif
                    </td>
                    <td class="p-4 whitespace-nowrap">
                        <span class="text-amber-400 font-bold">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </span>
                        <span class="text-xs text-stone-400 font-semibold ml-1">({{ $review->rating }}/5)</span>
                    </td>
                    <td class="p-4 max-w-xs">
                        <p class="text-stone-600 line-clamp-2 text-xs leading-relaxed" title="{{ $review->review }}">
                            “{{ $review->review }}”
                        </p>
                        <span class="text-[10px] text-stone-400 mt-0.5 block">{{ $review->created_at ? $review->created_at->diffForHumans() : 'Recently' }}</span>
                    </td>
                    <td class="p-4 whitespace-nowrap">
                        <form method="POST" action="{{ route('admin.reviews.toggleStatus', $review->id) }}" class="inline-block">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-bold cursor-pointer transition-all {{ $review->status ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-amber-100 text-amber-700 hover:bg-amber-200' }}">
                                {{ $review->status ? '✓ Approved' : '⏳ Pending' }}
                            </button>
                        </form>
                    </td>
                    <td class="p-4 pr-6 text-right space-x-1.5 whitespace-nowrap">
                        <a href="{{ route('admin.reviews.edit', $review->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this customer review?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-stone-400">
                        No customer reviews found matching your query.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile View -->
    <div class="md:hidden divide-y divide-stone-100">
        @forelse($reviews as $review)
        <div class="p-4 space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ $review->user?->avatar_url ?? asset('assets/images/testimonial/customer-1.webp') }}" 
                         alt="{{ $review->user?->name }}" 
                         class="w-10 h-10 rounded-full object-cover border border-stone-200"
                    />
                    <div>
                        <p class="font-bold text-stone-900 text-sm">{{ $review->user?->name ?? 'Anonymous User' }}</p>
                        <span class="text-amber-400 text-xs font-bold">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.reviews.toggleStatus', $review->id) }}">
                    @csrf
                    <button type="submit" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $review->status ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $review->status ? 'Approved' : 'Pending' }}
                    </button>
                </form>
            </div>

            <p class="text-xs text-stone-600 bg-stone-50 p-2.5 rounded-xl border border-stone-150 italic">
                “{{ $review->review }}”
            </p>

            @if($review->product)
                <p class="text-xs text-stone-500 font-semibold truncate">
                    Product: <span class="text-rose-600">{{ $review->product->name }}</span>
                </p>
            @endif

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-stone-100">
                <a href="{{ route('admin.reviews.edit', $review->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this review?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold">
                        Delete
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="p-6 text-center text-stone-400 text-sm">
            No customer reviews found.
        </div>
        @endforelse
    </div>

    @if($reviews->hasPages())
        <div class="p-4 border-t border-stone-100">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
