<!-- Orders Desktop Table View -->
<div class="hidden md:block overflow-x-auto">
  <table class="w-full text-left border-collapse">
    <thead>
      <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
        <th class="p-4 pl-6 w-10">
          <input type="checkbox"
                 :checked="isAllSelected()"
                 @change="toggleSelectAll($event)"
                 class="w-4 h-4 rounded text-rose-500 border-stone-300 focus:ring-rose-500">
        </th>
        <th class="p-4">Order No</th>
        <th class="p-4">Customer</th>
        <th class="p-4">Date</th>
        <th class="p-4 text-center">Items</th>
        <th class="p-4">Total Amount</th>
        <th class="p-4">Payment</th>
        <th class="p-4">Status</th>
        <th class="p-4 text-center">Risk Status</th>
        <th class="p-4 pr-6 text-right">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
      @forelse($orders as $order)
      @php
        $isFake = $order->is_fake;
        $score = $order->fraud_score ?? 0;
        
        $rowClass = '';
        $borderAccent = '';
        if ($isFake) {
          $rowClass = 'bg-red-50/20 hover:bg-red-50/30';
          $borderAccent = 'border-l-4 border-l-red-500';
        } elseif ($score >= 45) {
          $rowClass = 'bg-amber-50/20 hover:bg-amber-50/30';
          $borderAccent = 'border-l-4 border-l-amber-500';
        } else {
          $rowClass = 'hover:bg-stone-50/50';
        }
      @endphp
      <tr class="{{ $rowClass }} {{ $borderAccent }} transition-all">
        <td class="p-4 pl-6">
          <input type="checkbox"
                 value="{{ $order->id }}"
                 x-model="selectedOrders"
                 class="order-checkbox w-4 h-4 rounded text-rose-500 border-stone-300 focus:ring-rose-500">
        </td>
        <td class="p-4 font-mono font-bold text-rose-500 whitespace-nowrap">
          <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline">
            #{{ $order->order_no }}
          </a>
        </td>
        <td class="p-4">
          @if($order->user)
            <p class="font-bold text-stone-900 whitespace-nowrap">{{ $order->user->name }}</p>
            <p class="text-xs text-stone-400 font-mono whitespace-nowrap">{{ $order->user->email }}</p>
          @else
            <p class="font-bold text-stone-900 whitespace-nowrap">{{ ($order->shipping_address['first_name'] ?? '') . ' ' . ($order->shipping_address['last_name'] ?? '') }}</p>
            <p class="text-xs text-stone-400 font-mono whitespace-nowrap">{{ $order->shipping_address['email'] ?? 'guest@shohojkena.com' }}</p>
          @endif
          <p class="text-xs text-stone-500 mt-0.5 whitespace-nowrap"><span class="font-semibold">Phone:</span> {{ $order->shipping_address['phone'] ?? 'N/A' }}</p>
        </td>
        <td class="p-4 text-xs text-stone-500 whitespace-nowrap">
          {{ $order->created_at->format('M d, Y') }}<br>
          <span class="text-[10px] text-stone-400 font-mono">{{ $order->created_at->format('h:i A') }}</span>
        </td>
        <td class="p-4 text-center font-semibold whitespace-nowrap">
          {{ $order->orderItems->sum('quantity') }}
        </td>
        <td class="p-4 font-bold text-stone-900 whitespace-nowrap">
          {{ formatPrice($order->total) }}
        </td>
        <td class="p-4 whitespace-nowrap">
          <span class="text-xs font-bold uppercase">{{ $order->payment_method }}</span>
          <span class="text-xs block text-stone-400 capitalize">Payment: {{ $order->payment_status }}</span>
        </td>
        <!-- Live AJAX Order Status Selector -->
        <td class="p-4 whitespace-nowrap">
          <select @change="updateOrderStatus({{ $order->id }}, $event.target.value)"
                  class="text-xs font-bold py-1 px-2.5 rounded-full border-0 cursor-pointer focus:ring-2 focus:ring-rose-500 transition-all capitalize"
                  :class="{
                    'bg-amber-50 text-amber-600': getStatus({{ $order->id }}, '{{ $order->status }}') === 'pending',
                    'bg-blue-50 text-blue-600': getStatus({{ $order->id }}, '{{ $order->status }}') === 'confirmed',
                    'bg-indigo-50 text-indigo-600': getStatus({{ $order->id }}, '{{ $order->status }}') === 'processing',
                    'bg-purple-50 text-purple-600': getStatus({{ $order->id }}, '{{ $order->status }}') === 'shipped',
                    'bg-emerald-50 text-emerald-600': getStatus({{ $order->id }}, '{{ $order->status }}') === 'delivered',
                    'bg-rose-50 text-rose-600': getStatus({{ $order->id }}, '{{ $order->status }}') === 'cancelled',
                    'bg-stone-100 text-stone-500': getStatus({{ $order->id }}, '{{ $order->status }}') === 'incomplete'
                  }">
            @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'incomplete'] as $st)
              <option value="{{ $st }}" :selected="getStatus({{ $order->id }}, '{{ $order->status }}') === '{{ $st }}'" class="capitalize font-semibold text-stone-800 bg-white">
                {{ $st === 'incomplete' ? 'incomplete (Abandoned)' : ucfirst($st) }}
              </option>
            @endforeach
          </select>
        </td>
        <!-- Risk Status -->
        <td class="p-4 text-center whitespace-nowrap">
          <template x-if="getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})" title="Click to toggle Fraud status">
              <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
              FRAUD
            </span>
          </template>
          <template x-if="!getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
            <span>
              @if($score >= 60)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})" title="Click to toggle Fraud status">
                  HIGH RISK ({{ $score }}%)
                </span>
              @elseif($score >= 45)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-250 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})" title="Click to toggle Fraud status">
                  SUSPICIOUS ({{ $score }}%)
                </span>
              @else
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})" title="Click to toggle Fraud status">
                  CLEAN ({{ $score }}%)
                </span>
              @endif
            </span>
          </template>
        </td>
        <!-- Action buttons -->
        <td class="p-4 pr-6 text-right whitespace-nowrap">
          <div class="inline-flex items-center gap-1.5">
            <!-- Toggle fake status button -->
            <button type="button" @click="toggleFakeStatus({{ $order->id }})" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-600 transition-all" title="Toggle Fraud Status">
              <template x-if="getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
              </template>
              <template x-if="!getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
              </template>
            </button>
            
            <!-- View Details link -->
            <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="View details">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
            </a>

            @if(auth()->user()->isSuperAdmin())
            <button type="button" @click="deleteOrder({{ $order->id }}, '{{ $order->order_no }}')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-red-50 hover:text-red-650 text-stone-600 transition-all" title="Delete Order">
              <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"></path></svg>
            </button>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="10" class="p-8 text-center text-stone-400">
          No orders found matching the filter criteria.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Mobile Responsive Orders Cards View -->
<div class="md:hidden divide-y divide-stone-100">
  @forelse($orders as $order)
  @php
    $isFake = $order->is_fake;
    $score = $order->fraud_score ?? 0;
    
    $cardBg = 'bg-white';
    $accentBorder = 'border-l-4 border-l-stone-200';
    if ($isFake) {
      $cardBg = 'bg-red-50/20';
      $accentBorder = 'border-l-4 border-l-red-500';
    } elseif ($score >= 45) {
      $cardBg = 'bg-amber-50/20';
      $accentBorder = 'border-l-4 border-l-amber-500';
    }
  @endphp
  <div class="p-4 space-y-3 {{ $cardBg }} {{ $accentBorder }}">
    <!-- Order Header: Checkbox, Order No & Date -->
    <div class="flex items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <input type="checkbox" value="{{ $order->id }}" x-model="selectedOrders" class="order-checkbox w-4 h-4 rounded text-rose-500 border-stone-300 focus:ring-rose-500">
        <a href="{{ route('admin.orders.show', $order->id) }}" class="font-mono font-bold text-rose-500 text-sm hover:underline">
          #{{ $order->order_no }}
        </a>
      </div>
      <span class="text-[11px] text-stone-400 font-mono">
        {{ $order->created_at->format('M d, h:i A') }}
      </span>
    </div>

    <!-- Customer Info -->
    <div class="text-xs space-y-0.5">
      @if($order->user)
        <p class="font-bold text-stone-900 text-sm">{{ $order->user->name }}</p>
        <p class="text-stone-400 font-mono text-[11px]">{{ $order->user->email }}</p>
      @else
        <p class="font-bold text-stone-900 text-sm">{{ ($order->shipping_address['first_name'] ?? '') . ' ' . ($order->shipping_address['last_name'] ?? '') }}</p>
        <p class="text-stone-400 font-mono text-[11px]">{{ $order->shipping_address['email'] ?? 'guest@shohojkena.com' }}</p>
      @endif
      <p class="text-stone-500"><span class="font-semibold">Phone:</span> {{ $order->shipping_address['phone'] ?? 'N/A' }}</p>
    </div>

    <!-- Status & Risk Badges -->
    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
      <select @change="updateOrderStatus({{ $order->id }}, $event.target.value)"
              class="text-xs font-bold py-1 px-2.5 rounded-full border-0 cursor-pointer focus:ring-2 focus:ring-rose-500 transition-all capitalize">
        @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'incomplete'] as $st)
          <option value="{{ $st }}" :selected="getStatus({{ $order->id }}, '{{ $order->status }}') === '{{ $st }}'" class="capitalize font-semibold text-stone-800 bg-white">
            {{ $st === 'incomplete' ? 'incomplete' : ucfirst($st) }}
          </option>
        @endforeach
      </select>

      <div>
        <template x-if="getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
          <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 border border-red-200 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})">FRAUD</span>
        </template>
        <template x-if="!getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
          <span>
            @if($score >= 60)
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-600 border border-red-200 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})">HIGH RISK ({{ $score }}%)</span>
            @elseif($score >= 45)
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-250 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})">SUSPICIOUS ({{ $score }}%)</span>
            @else
              <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100 cursor-pointer" @click="toggleFakeStatus({{ $order->id }})">CLEAN ({{ $score }}%)</span>
            @endif
          </span>
        </template>
      </div>
    </div>

    <!-- Amounts & Payment -->
    <div class="bg-stone-50 rounded-xl p-2.5 flex items-center justify-between text-xs border border-stone-150">
      <div>
        <span class="text-stone-400 block text-[10px] uppercase font-bold">Payment</span>
        <span class="font-bold text-stone-800 uppercase">{{ $order->payment_method }}</span>
        <span class="text-[10px] text-stone-500 block capitalize">({{ $order->payment_status }})</span>
      </div>
      <div class="text-right">
        <span class="text-stone-400 block text-[10px] uppercase font-bold">{{ $order->orderItems->sum('quantity') }} items</span>
        <span class="font-bold text-rose-500 text-sm">{{ formatPrice($order->total) }}</span>
      </div>
    </div>

    <!-- Actions Bar -->
    <div class="flex items-center justify-end gap-2 pt-1">
      <a href="{{ route('admin.orders.show', $order->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        View Order
      </a>
      <button type="button" @click="toggleFakeStatus({{ $order->id }})" class="px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors flex items-center gap-1">
        <template x-if="getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
          <span class="text-emerald-600 font-bold">Mark Clean</span>
        </template>
        <template x-if="!getFakeStatus({{ $order->id }}, {{ $isFake ? 'true' : 'false' }})">
          <span class="text-red-500 font-bold">Mark Fraud</span>
        </template>
      </button>
      @if(auth()->user()->isSuperAdmin())
      <button type="button" @click="deleteOrder({{ $order->id }}, '{{ $order->order_no }}')" class="px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold hover:bg-rose-100 transition-colors flex items-center gap-1">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
      </button>
      @endif
    </div>
  </div>
  @empty
  <div class="p-6 text-center text-stone-400 text-sm">
    No orders found matching the filter criteria.
  </div>
  @endforelse
</div>

@if($orders->hasPages())
<div class="p-4 border-t border-stone-100 bg-stone-50/50">
  {{ $orders->links() }}
</div>
@endif
