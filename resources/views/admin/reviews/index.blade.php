@extends('layouts.admin')

@section('title', 'Customer Reviews')
@section('page_title', 'Customer Reviews')

@section('content')
<div class="space-y-5">
    <!-- Header Title & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-2xs">
        <div class="space-y-0.5">
            <h3 class="text-base sm:text-lg font-bold text-stone-900 tracking-tight">Customer Reviews & Testimonials</h3>
            <p class="text-xs sm:text-sm text-stone-500">Manage, approve, or add custom customer reviews with avatar photos.</p>
        </div>
        <a href="{{ route('admin.reviews.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 active:scale-[0.98] text-white text-xs sm:text-sm font-semibold transition-all shadow-sm shadow-rose-200 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path></svg>
            <span>Add New Review</span>
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-stone-200/80 p-3.5 sm:p-4 shadow-2xs">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
            <div class="sm:col-span-5 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer, product or text..." class="w-full h-10 sm:h-9 pl-9 pr-3 text-base sm:text-xs bg-stone-50/80 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-3 sm:top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
            </div>
            <div class="sm:col-span-3">
                <select name="status" class="w-full h-10 sm:h-9 px-3 text-base sm:text-xs bg-stone-50/80 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none text-stone-700 font-medium">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Approved / Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Pending / Hidden</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="rating" class="w-full h-10 sm:h-9 px-3 text-base sm:text-xs bg-stone-50/80 border border-stone-200 rounded-xl focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all outline-none text-stone-700 font-medium">
                    <option value="">All Ratings</option>
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ request('rating') == $r ? 'selected' : '' }}>{{ $r }} Stars (★)</option>
                    @endfor
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 h-10 sm:h-9 inline-flex items-center justify-center px-3 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold transition-all">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'status', 'rating']))
                    <a href="{{ route('admin.reviews.index') }}" class="h-10 sm:h-9 inline-flex items-center justify-center px-3 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-semibold transition-all">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Main Content Container -->
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-2xs overflow-hidden">
        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/70 text-stone-500 text-[11px] font-bold uppercase tracking-wider border-b border-stone-200/70">
                        <th class="py-3.5 px-4 pl-6">Customer</th>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Rating</th>
                        <th class="py-3.5 px-4">Review</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 pr-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs text-stone-700">
                    @forelse($reviews as $review)
                    <tr class="hover:bg-stone-50/60 transition-colors">
                        <td class="py-3.5 px-4 pl-6">
                            <div class="flex items-center gap-3">
                                <img src="{{ $review->user?->avatar_url ?? asset('assets/images/testimonial/customer-1.webp') }}" 
                                     alt="{{ $review->user?->name }}" 
                                     class="w-9 h-9 rounded-full object-cover border border-stone-200/80 shadow-2xs shrink-0"
                                     onerror="this.onerror=null; this.src='{{ asset('assets/images/testimonial/customer-1.webp') }}';"
                                />
                                <div>
                                    <p class="font-bold text-stone-900 leading-tight">{{ $review->user?->name ?? 'Anonymous' }}</p>
                                    <p class="text-[11px] text-stone-400 font-mono truncate max-w-[150px]">{{ $review->user?->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($review->product)
                                <a href="{{ route('product.show', $review->product->slug) }}" target="_blank" class="font-semibold text-stone-800 hover:text-rose-600 transition-colors max-w-[180px] truncate block" title="{{ $review->product->name }}">
                                    {{ $review->product->name }}
                                </a>
                            @else
                                <span class="text-stone-400 italic">Global Review</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                                <span class="text-amber-400 font-bold tracking-tight text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </span>
                                <span class="text-[11px] text-stone-500 font-semibold">({{ $review->rating }}.0)</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 max-w-xs">
                            <p class="text-stone-600 line-clamp-2 text-xs leading-relaxed" title="{{ $review->review }}">
                                “{{ $review->review }}”
                            </p>
                            <span class="text-[10px] text-stone-400 mt-0.5 block">{{ $review->created_at ? $review->created_at->diffForHumans() : 'Recently' }}</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.reviews.toggleStatus', $review->id) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold transition-all cursor-pointer {{ $review->status ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 border border-amber-200/80 hover:bg-amber-100' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $review->status ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    <span>{{ $review->status ? 'Approved' : 'Pending' }}</span>
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-4 pr-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.reviews.edit', $review->id) }}" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 transition-all" title="Edit Review">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" class="inline-block" onsubmit="return confirm('Delete this review permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition-all" title="Delete Review">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-stone-400 text-xs">
                            No customer reviews found matching your search.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile App Card View (lg:hidden) -->
        <div class="lg:hidden divide-y divide-stone-100">
            @forelse($reviews as $review)
            <div class="p-4 space-y-3 bg-white hover:bg-stone-50/40 transition-colors">
                <!-- Top Row: User Avatar, Name & Status Toggle -->
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $review->user?->avatar_url ?? asset('assets/images/testimonial/customer-1.webp') }}" 
                             alt="{{ $review->user?->name }}" 
                             class="w-10 h-10 rounded-full object-cover border border-stone-200 shadow-2xs shrink-0"
                             onerror="this.onerror=null; this.src='{{ asset('assets/images/testimonial/customer-1.webp') }}';"
                        />
                        <div class="min-w-0">
                            <h4 class="font-bold text-stone-900 text-sm truncate leading-snug">{{ $review->user?->name ?? 'Anonymous' }}</h4>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="text-amber-400 text-xs font-bold tracking-tight">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </span>
                                <span class="text-[11px] text-stone-400 font-medium">• {{ $review->created_at ? $review->created_at->diffForHumans() : 'Recently' }}</span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.reviews.toggleStatus', $review->id) }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold transition-all {{ $review->status ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80 active:bg-emerald-100' : 'bg-amber-50 text-amber-700 border border-amber-200/80 active:bg-amber-100' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $review->status ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span>{{ $review->status ? 'Approved' : 'Pending' }}</span>
                        </button>
                    </form>
                </div>

                <!-- Product Link if present -->
                @if($review->product)
                    <div class="flex items-center gap-1.5 text-xs text-stone-500 font-medium bg-stone-50 px-3 py-1.5 rounded-lg border border-stone-150">
                        <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                        <span class="truncate text-stone-800 font-semibold">{{ $review->product->name }}</span>
                    </div>
                @endif

                <!-- Review Content -->
                <p class="text-xs text-stone-700 leading-relaxed bg-rose-50/30 p-3 rounded-xl border border-rose-100/60 font-normal italic">
                    “{{ $review->review }}”
                </p>

                <!-- Card Actions -->
                <div class="flex items-center justify-end gap-2 pt-1">
                    <a href="{{ route('admin.reviews.edit', $review->id) }}" class="flex-1 inline-flex items-center justify-center gap-1.5 h-9 rounded-xl bg-stone-100 active:bg-stone-200 text-stone-800 text-xs font-semibold transition-all">
                        <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Edit
                    </a>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" class="flex-1" onsubmit="return confirm('Delete this review permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 h-9 rounded-xl bg-rose-50 active:bg-rose-100 text-rose-600 text-xs font-semibold transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="py-10 px-4 text-center text-stone-400 text-xs">
                No customer reviews found.
            </div>
            @endforelse
        </div>

        @if($reviews->hasPages())
            <div class="p-3.5 sm:p-4 border-t border-stone-100 bg-stone-50/50">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

