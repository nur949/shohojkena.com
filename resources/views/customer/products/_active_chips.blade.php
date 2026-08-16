@if(!empty($activeFilters) && count($activeFilters) > 0)
    <div class="flex flex-wrap items-center gap-2 mb-6 pb-2 border-b border-stone-100">
        <span class="text-[11px] font-extrabold text-stone-500 uppercase tracking-widest mr-1">Active Filters:</span>
        @foreach($activeFilters as $filter)
            <button type="button" 
                onclick="window.productsFilter?.removeFilter('{{ $filter['type'] }}', '{{ $filter['val'] }}')" 
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 text-rose-700 text-xs font-bold border border-rose-200/90 hover:bg-rose-100 hover:border-rose-300 transition-all shadow-2xs group cursor-pointer"
                title="Remove {{ $filter['label'] }}"
            >
                <span>{{ $filter['label'] }}</span>
                <span class="w-4 h-4 rounded-full bg-rose-200/60 flex items-center justify-center group-hover:bg-rose-500 group-hover:text-white transition-colors">
                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </span>
            </button>
        @endforeach
        <button type="button" onclick="window.productsFilter?.clearAllFilters()" class="text-xs font-bold text-stone-600 hover:text-rose-600 underline ml-2 transition-colors cursor-pointer">
            Clear all
        </button>
    </div>
@endif
