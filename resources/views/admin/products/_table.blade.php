<!-- Desktop View: Table (Visible on md and larger) -->
<div class="hidden md:block overflow-x-auto">
  <table class="w-full text-left border-collapse">
    <thead>
      <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
        <th class="p-4 pl-6">Product</th>
        <th class="p-4">SKU / Code</th>
        <th class="p-4">Category / Brand</th>
        <th class="p-4">Price</th>
        <th class="p-4 text-center">Stock</th>
        <th class="p-4">Highlights</th>
        <th class="p-4">Status</th>
        <th class="p-4 pr-6 text-right">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
      @forelse($products as $product)
      <tr class="hover:bg-stone-50/60 transition-colors group">
        <td class="p-4 pl-6">
          <div class="flex items-center gap-3">
            <img src="{{ $product->primary_image_url }}"
                 alt="Product"
                 @click="openQuickView({{ json_encode($product) }})"
                 class="h-10 w-10 rounded-lg object-cover border border-stone-200 cursor-pointer hover:opacity-80 transition-opacity flex-shrink-0">
            <div class="min-w-0">
              <button type="button" @click="openQuickView({{ json_encode($product) }})" class="font-bold text-stone-900 line-clamp-1 text-sm text-left hover:text-rose-600 transition-colors">
                {{ $product->name }}
              </button>
            </div>
          </div>
        </td>
        <td class="p-4 font-mono text-xs whitespace-nowrap">
          <span class="font-bold text-rose-500 block">SKU: {{ $product->sku }}</span>
          <span class="text-stone-400">Code: {{ $product->product_code ?? 'N/A' }}</span>
        </td>
        <td class="p-4 text-xs whitespace-nowrap">
          <span class="font-semibold text-stone-800 block">{{ $product->category->name }}</span>
          <span class="text-stone-400">{{ $product->brand?->name ?? 'No Brand' }}</span>
        </td>
        <td class="p-4 whitespace-nowrap">
          @if($product->discount_price)
          <span class="font-bold text-stone-900">{{ formatPrice($product->discount_price) }}</span>
          <span class="line-through text-xs text-stone-400 block">{{ formatPrice($product->price) }}</span>
          @else
          <span class="font-bold text-stone-900">{{ formatPrice($product->price) }}</span>
          @endif
        </td>
        <!-- AJAX Stock Quantity Modifier -->
        <td class="p-4 text-center whitespace-nowrap">
          <div class="inline-flex items-center border border-stone-200 rounded-lg bg-stone-50/50 overflow-hidden shadow-2xs">
            <button type="button" @click="updateStock({{ $product->id }}, -1)" class="px-2 py-1 text-stone-500 hover:bg-stone-200 hover:text-stone-900 font-bold text-xs border-r border-stone-200 transition-colors">-</button>
            <span class="px-2.5 py-1 text-xs font-bold min-w-[32px] text-center"
                  :class="{
                    'text-rose-600 bg-rose-50': (stockMap[{{ $product->id }}] !== undefined ? stockMap[{{ $product->id }}] : {{ $product->stock_quantity }}) <= 0,
                    'text-amber-600 bg-amber-50': (stockMap[{{ $product->id }}] !== undefined ? stockMap[{{ $product->id }}] : {{ $product->stock_quantity }}) > 0 && (stockMap[{{ $product->id }}] !== undefined ? stockMap[{{ $product->id }}] : {{ $product->stock_quantity }}) <= 5,
                    'text-stone-800': (stockMap[{{ $product->id }}] !== undefined ? stockMap[{{ $product->id }}] : {{ $product->stock_quantity }}) > 5
                  }"
                  x-text="stockMap[{{ $product->id }}] !== undefined ? stockMap[{{ $product->id }}] : {{ $product->stock_quantity }}">
              {{ $product->stock_quantity }}
            </span>
            <button type="button" @click="updateStock({{ $product->id }}, 1)" class="px-2 py-1 text-stone-500 hover:bg-stone-200 hover:text-stone-900 font-bold text-xs border-l border-stone-200 transition-colors">+</button>
          </div>
        </td>
        <!-- Highlights Toggles -->
        <td class="p-4 whitespace-nowrap">
          <div class="flex flex-wrap gap-1 text-[10px]">
            <button type="button"
                    @click="toggleHighlight({{ $product->id }}, 'is_featured')"
                    class="px-2 py-0.5 rounded-full font-bold transition-colors cursor-pointer"
                    :class="(highlightMap[{{ $product->id }}]?.is_featured ?? {{ $product->is_featured ? 'true' : 'false' }}) ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-stone-100 text-stone-400 hover:bg-stone-200'">
              Featured
            </button>
            <button type="button"
                    @click="toggleHighlight({{ $product->id }}, 'is_new_arrival')"
                    class="px-2 py-0.5 rounded-full font-bold transition-colors cursor-pointer"
                    :class="(highlightMap[{{ $product->id }}]?.is_new_arrival ?? {{ $product->is_new_arrival ? 'true' : 'false' }}) ? 'bg-amber-50 text-amber-600 border border-amber-200' : 'bg-stone-100 text-stone-400 hover:bg-stone-200'">
              New
            </button>
            <button type="button"
                    @click="toggleHighlight({{ $product->id }}, 'is_best_selling')"
                    class="px-2 py-0.5 rounded-full font-bold transition-colors cursor-pointer"
                    :class="(highlightMap[{{ $product->id }}]?.is_best_selling ?? {{ $product->is_best_selling ? 'true' : 'false' }}) ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-stone-100 text-stone-400 hover:bg-stone-200'">
              Best
            </button>
          </div>
        </td>
        <!-- AJAX Status Toggle -->
        <td class="p-4 whitespace-nowrap">
          <button type="button"
                  @click="toggleStatus({{ $product->id }})"
                  class="px-2.5 py-1 rounded-full text-xs font-semibold transition-all cursor-pointer inline-flex items-center gap-1.5"
                  :class="(statusMap[{{ $product->id }}] !== undefined ? statusMap[{{ $product->id }}] : {{ $product->status ? 'true' : 'false' }}) ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' : 'bg-stone-100 text-stone-500 hover:bg-stone-200'">
            <span class="w-1.5 h-1.5 rounded-full" :class="(statusMap[{{ $product->id }}] !== undefined ? statusMap[{{ $product->id }}] : {{ $product->status ? 'true' : 'false' }}) ? 'bg-emerald-500' : 'bg-stone-400'"></span>
            <span x-text="(statusMap[{{ $product->id }}] !== undefined ? statusMap[{{ $product->id }}] : {{ $product->status ? 'true' : 'false' }}) ? 'Active' : 'Inactive'">{{ $product->status ? 'Active' : 'Inactive' }}</span>
          </button>
        </td>
        <!-- Actions -->
        <td class="p-4 pr-6 text-right space-x-1.5 whitespace-nowrap">
          <button type="button"
                  @click="openQuickView({{ json_encode($product) }})"
                  class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600"
                  title="Quick View">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
          </button>
          <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
          </a>
          <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" class="inline-block confirm-submit" data-title="Delete Product?" data-text="Are you sure you want to delete this product?">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Delete">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="8" class="p-8 text-center text-stone-400">
          No products found matching that query.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Mobile Responsive Card View -->
<div class="md:hidden divide-y divide-stone-100">
  @forelse($products as $product)
  <div class="p-4 space-y-3 bg-white">
    <!-- Header: Image, Title & SKU -->
    <div class="flex items-start gap-3">
      <img src="{{ $product->primary_image_url }}"
           alt="Product"
           @click="openQuickView({{ json_encode($product) }})"
           class="h-14 w-14 rounded-xl object-cover border border-stone-200 flex-shrink-0 cursor-pointer">
      <div class="min-w-0 flex-1">
        <h4 @click="openQuickView({{ json_encode($product) }})" class="font-bold text-stone-900 text-sm cursor-pointer hover:text-rose-600 leading-tight line-clamp-2">
          {{ $product->name }}
        </h4>
        <div class="text-xs text-stone-500 mt-1 space-y-0.5">
          <p><span class="font-semibold text-rose-500">SKU:</span> {{ $product->sku }}</p>
          <p><span class="font-semibold text-stone-700">{{ $product->category->name }}</span> @if($product->brand) • {{ $product->brand->name }} @endif</p>
        </div>
      </div>
    </div>

    <!-- Highlights Badges on Mobile -->
    <div class="flex flex-wrap gap-1 text-[10px] pt-1 border-t border-stone-100">
      <button type="button"
              @click="toggleHighlight({{ $product->id }}, 'is_featured')"
              class="px-2 py-0.5 rounded-full font-bold transition-colors cursor-pointer"
              :class="(highlightMap[{{ $product->id }}]?.is_featured ?? {{ $product->is_featured ? 'true' : 'false' }}) ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-stone-100 text-stone-400'">
        Featured
      </button>
      <button type="button"
              @click="toggleHighlight({{ $product->id }}, 'is_new_arrival')"
              class="px-2 py-0.5 rounded-full font-bold transition-colors cursor-pointer"
              :class="(highlightMap[{{ $product->id }}]?.is_new_arrival ?? {{ $product->is_new_arrival ? 'true' : 'false' }}) ? 'bg-amber-50 text-amber-600 border border-amber-200' : 'bg-stone-100 text-stone-400'">
        New
      </button>
      <button type="button"
              @click="toggleHighlight({{ $product->id }}, 'is_best_selling')"
              class="px-2 py-0.5 rounded-full font-bold transition-colors cursor-pointer"
              :class="(highlightMap[{{ $product->id }}]?.is_best_selling ?? {{ $product->is_best_selling ? 'true' : 'false' }}) ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-stone-100 text-stone-400'">
        Best
      </button>
    </div>

    <!-- Price & Status Toggle -->
    <div class="flex items-center justify-between pt-1 border-t border-stone-100 text-xs">
      <div>
        @if($product->discount_price)
        <span class="font-bold text-stone-900 text-sm">{{ formatPrice($product->discount_price) }}</span>
        <span class="line-through text-stone-400 text-[10px] ml-1">{{ formatPrice($product->price) }}</span>
        @else
        <span class="font-bold text-stone-900 text-sm">{{ formatPrice($product->price) }}</span>
        @endif
      </div>

      <!-- Mobile Status Toggle -->
      <button type="button"
              @click="toggleStatus({{ $product->id }})"
              class="px-2.5 py-0.5 rounded-full text-xs font-semibold transition-all cursor-pointer inline-flex items-center gap-1"
              :class="(statusMap[{{ $product->id }}] !== undefined ? statusMap[{{ $product->id }}] : {{ $product->status ? 'true' : 'false' }}) ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-100 text-stone-500'">
        <span class="w-1.5 h-1.5 rounded-full" :class="(statusMap[{{ $product->id }}] !== undefined ? statusMap[{{ $product->id }}] : {{ $product->status ? 'true' : 'false' }}) ? 'bg-emerald-500' : 'bg-stone-400'"></span>
        <span x-text="(statusMap[{{ $product->id }}] !== undefined ? statusMap[{{ $product->id }}] : {{ $product->status ? 'true' : 'false' }}) ? 'Active' : 'Inactive'">{{ $product->status ? 'Active' : 'Inactive' }}</span>
      </button>
    </div>

    <!-- Stock Counter & Actions Toolbar -->
    <div class="flex items-center justify-between bg-stone-50 p-2.5 rounded-xl text-xs border border-stone-150 gap-2">
      <div class="flex items-center gap-1.5">
        <span class="text-stone-500 font-medium">Stock:</span>
        <div class="inline-flex items-center border border-stone-200 rounded-lg bg-white overflow-hidden shadow-2xs">
          <button type="button" @click="updateStock({{ $product->id }}, -1)" class="px-2 py-0.5 text-stone-600 font-bold hover:bg-stone-100">-</button>
          <span class="px-2 py-0.5 font-bold text-xs" x-text="stockMap[{{ $product->id }}] !== undefined ? stockMap[{{ $product->id }}] : {{ $product->stock_quantity }}">{{ $product->stock_quantity }}</span>
          <button type="button" @click="updateStock({{ $product->id }}, 1)" class="px-2 py-0.5 text-stone-600 font-bold hover:bg-stone-100">+</button>
        </div>
      </div>

      <div class="flex items-center gap-1.5">
        <button type="button" @click="openQuickView({{ json_encode($product) }})" class="p-1.5 bg-white border border-stone-200 rounded-lg text-stone-700 hover:bg-stone-100" title="Quick View">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </button>
        <a href="{{ route('admin.products.edit', $product->id) }}" class="px-2.5 py-1 bg-white border border-stone-200 rounded-lg text-stone-700 font-semibold hover:bg-stone-100 text-xs">
          Edit
        </a>
        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" class="inline-block confirm-submit" data-title="Delete Product?">
          @csrf
          @method('DELETE')
          <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg border border-transparent">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
          </button>
        </form>
      </div>
    </div>
  </div>
  @empty
  <div class="p-8 text-center text-stone-400 text-sm">
    No products found matching that query.
  </div>
  @endforelse
</div>

@if($products->hasPages())
<div class="p-4 border-t border-stone-100 bg-stone-50/50">
  {{ $products->links() }}
</div>
@endif
