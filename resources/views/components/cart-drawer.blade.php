<div x-data="cartDrawer" 
    class="relative z-50"
    x-show="isOpen"
    x-cloak
    x-init="htmlContent = document.getElementById('cart-drawer-items-container')?.innerHTML || ''"
>
    <!-- Backdrop overlay -->
    <div x-show="isOpen" 
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="closeDrawer()"
        class="fixed inset-0 bg-stone-950/60 backdrop-blur-xs"
        style="will-change: opacity;"
    ></div>

    <!-- Drawer Panel Wrapper -->
    <div class="fixed inset-y-0 right-0 max-w-full flex pointer-events-none">
        <div x-show="isOpen"
            x-transition:enter="transform transition ease-out duration-250"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="w-screen max-w-md bg-white shadow-2xl flex flex-col h-full pointer-events-auto border-l border-stone-200/50"
            style="will-change: transform; transform: translate3d(0,0,0);"
        >
            <!-- Header -->
            <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between shrink-0 bg-stone-50/50">
                <h2 class="text-base sm:text-lg font-extrabold font-display text-stone-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-stone-900" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Your Cart
                </h2>
                <button @click="closeDrawer()" class="text-stone-400 hover:text-stone-700 p-1.5 rounded-full hover:bg-stone-200/60 transition-all cursor-pointer active:scale-95" title="Close">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto p-4 relative min-h-0">
                <!-- Top Progress Bar for silent updates -->
                <div x-show="loading && htmlContent" x-cloak class="absolute top-0 left-0 right-0 h-1 bg-rose-500/20 overflow-hidden z-20">
                    <div class="h-full bg-rose-600 animate-pulse w-full"></div>
                </div>

                <!-- Cold Load Overlay -->
                <div x-show="loading && !htmlContent" x-cloak class="absolute inset-0 bg-white/90 backdrop-blur-xs flex flex-col justify-center items-center z-10 transition-all duration-200">
                    <div class="animate-spin rounded-full h-9 w-9 border-3 border-rose-600 border-t-transparent shadow-sm"></div>
                    <span class="text-xs font-bold text-stone-600 mt-2.5 tracking-wide">Loading cart...</span>
                </div>
                <div id="cart-drawer-items-container" class="h-full" x-html="htmlContent">
                    <!-- Default Skeleton Loader while cart initializes -->
                    <div class="space-y-3.5">
                        <div class="flex items-center gap-3 p-3 bg-stone-50 rounded-xl border border-stone-100 animate-pulse">
                            <div class="w-16 h-16 rounded-lg skeleton-shimmer flex-shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3.5 skeleton-shimmer rounded w-3/4"></div>
                                <div class="h-3 skeleton-shimmer rounded w-1/2"></div>
                                <div class="h-3 skeleton-shimmer rounded w-1/4"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-stone-50 rounded-xl border border-stone-100 animate-pulse">
                            <div class="w-16 h-16 rounded-lg skeleton-shimmer flex-shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3.5 skeleton-shimmer rounded w-2/3"></div>
                                <div class="h-3 skeleton-shimmer rounded w-1/3"></div>
                                <div class="h-3 skeleton-shimmer rounded w-1/4"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-stone-50 rounded-xl border border-stone-100 animate-pulse">
                            <div class="w-16 h-16 rounded-lg skeleton-shimmer flex-shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3.5 skeleton-shimmer rounded w-4/5"></div>
                                <div class="h-3 skeleton-shimmer rounded w-1/2"></div>
                                <div class="h-3 skeleton-shimmer rounded w-1/3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
