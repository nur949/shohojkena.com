@extends('layouts.admin')

@section('title', 'Manage Orders')
@section('page_title', 'Orders Management')

@section('content')
<div x-data="orderManager()" x-init="init()" class="space-y-6">

  <!-- Overview Stats Cards (Dynamic Real-Time Alpine Data) -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
    <!-- Active Orders -->
    <div class="bg-white rounded-2xl border border-stone-200/60 p-4 sm:p-5 shadow-sm flex items-center gap-3 sm:gap-4">
      <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-rose-50 flex items-center justify-center text-rose-500 flex-shrink-0">
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
      </div>
      <div>
        <span class="text-[10px] sm:text-xs font-semibold text-stone-400 uppercase tracking-wider block">Total Active</span>
        <span class="text-xl sm:text-2xl font-bold text-stone-900" x-text="stats.total">{{ $stats['total'] }}</span>
      </div>
    </div>

    <!-- Suspicious Orders -->
    <div class="bg-white rounded-2xl border border-stone-200/60 p-4 sm:p-5 shadow-sm flex items-center gap-3 sm:gap-4">
      <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 flex-shrink-0">
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
      </div>
      <div>
        <span class="text-[10px] sm:text-xs font-semibold text-stone-400 uppercase tracking-wider block">Suspicious</span>
        <span class="text-xl sm:text-2xl font-bold text-amber-600" x-text="stats.suspicious">{{ $stats['suspicious'] }}</span>
      </div>
    </div>

    <!-- Confirmed Fraud -->
    <div class="bg-white rounded-2xl border border-stone-200/60 p-4 sm:p-5 shadow-sm flex items-center gap-3 sm:gap-4">
      <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-500 flex-shrink-0">
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286Zm0 13.036h.008v.008H12v-.008Z"/></svg>
      </div>
      <div>
        <span class="text-[10px] sm:text-xs font-semibold text-stone-400 uppercase tracking-wider block">Fraud</span>
        <span class="text-xl sm:text-2xl font-bold text-red-500" x-text="stats.fake">{{ $stats['fake'] }}</span>
      </div>
    </div>

    <!-- Abandoned Leads -->
    <div class="bg-white rounded-2xl border border-stone-200/60 p-4 sm:p-5 shadow-sm flex items-center gap-3 sm:gap-4">
      <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-stone-100 flex items-center justify-center text-stone-500 flex-shrink-0">
        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15m0 0l6.75 6.75M4.5 12l6.75-6.75"/></svg>
      </div>
      <div>
        <span class="text-[10px] sm:text-xs font-semibold text-stone-400 uppercase tracking-wider block">Abandoned</span>
        <span class="text-xl sm:text-2xl font-bold text-stone-700" x-text="stats.incomplete">{{ $stats['incomplete'] }}</span>
      </div>
    </div>
  </div>

  <!-- Filters & Live Search Form -->
  <div class="bg-white rounded-2xl border border-stone-200/60 p-4 sm:p-6 shadow-sm">
    <form @submit.prevent="fetchOrders()" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
      <!-- Live Search Input -->
      <div class="md:col-span-2">
        <label for="q" class="text-xs font-bold text-stone-500 uppercase block mb-2">Live Search Orders</label>
        <div class="relative">
          <input type="text"
                 x-model.debounce.150ms="q"
                 @input="fetchOrders()"
                 placeholder="Order no, customer name, phone, email, or address..."
                 class="w-full pl-10 pr-8 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z"/></svg>
          </div>
          <button type="button" x-show="q" @click="q = ''; fetchOrders()" class="absolute right-2.5 top-2.5 text-stone-400 hover:text-stone-700 text-xs font-bold">✕</button>
        </div>
      </div>

      <!-- Status Filter -->
      <div>
        <label for="status" class="text-xs font-bold text-stone-500 uppercase block mb-2">Order Status</label>
        <select x-model="status" @change="fetchOrders()" class="w-full px-3 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500">
          <option value="">All Statuses</option>
          @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'incomplete'] as $st)
          <option value="{{ $st }}" class="capitalize">
            {{ $st === 'incomplete' ? 'Incomplete (Abandoned)' : ucfirst($st) }}
          </option>
          @endforeach
        </select>
      </div>

      <!-- Fraud Filter -->
      <div>
        <label for="fraud_status" class="text-xs font-bold text-stone-500 uppercase block mb-2">Fraud Status</label>
        <select x-model="fraudStatus" @change="fetchOrders()" class="w-full px-3 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500">
          <option value="">All Orders</option>
          <option value="clean">Legitimate Only</option>
          <option value="suspicious">Suspicious / At Risk</option>
          <option value="fake">Confirmed Fraud</option>
        </select>
      </div>

      <!-- Submit & Reset Buttons -->
      <div class="md:col-span-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2 border-t border-stone-100">
        <div class="flex gap-2">
          <button type="button" @click="resetFilters()" x-show="hasActiveFilters()" x-cloak class="w-full sm:w-auto text-center px-4 py-2 border border-stone-200 rounded-xl text-xs font-semibold text-stone-600 hover:bg-stone-50 transition-colors">
            Clear Filters
          </button>
        </div>
        <div class="flex gap-2 sm:gap-3">
          <a href="{{ route('admin.orders.create') }}" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-850 text-white text-xs font-semibold shadow-sm transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Order
          </a>
        </div>
      </div>
    </form>
  </div>

  <!-- Bulk Action Bar -->
  <div x-show="selectedOrders.length > 0" x-cloak class="bg-stone-900 text-white rounded-2xl p-4 shadow-md flex items-center justify-between flex-wrap gap-4 transition-all">
    <div class="flex items-center gap-3">
      <span class="text-sm font-semibold"><span class="text-rose-500 font-bold" x-text="selectedOrders.length">0</span> orders selected</span>
    </div>
    <div class="flex items-center gap-3">
      <select x-model="bulkAction" class="bg-stone-800 text-white border border-stone-700 px-3 py-1.5 rounded-xl text-xs focus:outline-none focus:border-rose-500">
        <option value="">Choose bulk action...</option>
        <option value="mark_fake">Mark as Fraudulent</option>
        <option value="mark_legitimate">Mark as Legitimate (Clean)</option>
        <option value="cancel">Cancel Orders</option>
        @if(auth()->user()->isSuperAdmin())
        <option value="delete">Delete Orders</option>
        @endif
        <option value="status_pending">Status: Pending</option>
        <option value="status_confirmed">Status: Confirmed</option>
        <option value="status_processing">Status: Processing</option>
        <option value="status_shipped">Status: Shipped</option>
        <option value="status_delivered">Status: Delivered</option>
      </select>
      <button type="button" @click="applyBulkAction()" :disabled="!bulkAction" class="bg-rose-500 hover:bg-rose-600 disabled:opacity-50 text-white px-4 py-1.5 rounded-xl text-xs font-semibold shadow transition-all">
        Apply Action
      </button>
    </div>
  </div>

  <!-- Orders Table & Mobile Cards Wrapper (Live Real-Time Loader) -->
  <div class="relative bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
    <!-- Loading Overlay -->
    <div x-show="loading" x-cloak class="absolute inset-0 bg-white/70 backdrop-blur-[1px] z-20 flex items-center justify-center">
      <div class="flex items-center gap-2 bg-stone-900 text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-lg animate-pulse">
        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        <span>Loading orders...</span>
      </div>
    </div>

    <!-- Dynamic Content Container -->
    <div id="orders-content-container" @click="handlePaginationClick($event)">
      @include('admin.orders._table')
    </div>
  </div>

</div>

<script>
  function orderManager() {
    return {
      q: '{{ request('q') }}',
      status: '{{ request('status') }}',
      fraudStatus: '{{ request('fraud_status') }}',
      loading: false,

      stats: {
        total: {{ $stats['total'] }},
        suspicious: {{ $stats['suspicious'] }},
        fake: {{ $stats['fake'] }},
        incomplete: {{ $stats['incomplete'] }}
      },

      statusMap: {},
      fakeMap: {},
      selectedOrders: [],
      bulkAction: '',

      init() {},

      hasActiveFilters() {
        return this.q || this.status || this.fraudStatus;
      },

      resetFilters() {
        this.q = '';
        this.status = '';
        this.fraudStatus = '';
        this.fetchOrders();
      },

      isAllSelected() {
        const checkboxes = document.querySelectorAll('.order-checkbox');
        if (checkboxes.length === 0) return false;
        return Array.from(checkboxes).every(cb => this.selectedOrders.includes(cb.value));
      },

      toggleSelectAll(e) {
        const checkboxes = document.querySelectorAll('.order-checkbox');
        if (e.target.checked) {
          this.selectedOrders = Array.from(checkboxes).map(cb => cb.value);
        } else {
          this.selectedOrders = [];
        }
      },

      getStatus(orderId, defaultStatus) {
        return this.statusMap[orderId] !== undefined ? this.statusMap[orderId] : defaultStatus;
      },

      getFakeStatus(orderId, defaultFake) {
        return this.fakeMap[orderId] !== undefined ? this.fakeMap[orderId] : defaultFake;
      },

      handlePaginationClick(e) {
        const link = e.target.closest('a');
        if (link && link.href && (link.closest('.pagination') || link.closest('nav'))) {
          e.preventDefault();
          this.fetchOrders(link.href);
        }
      },

      fetchOrders(overrideUrl = null) {
        this.loading = true;
        let url = overrideUrl;

        if (!url) {
          const params = new URLSearchParams({
            q: this.q || '',
            status: this.status || '',
            fraud_status: this.fraudStatus || ''
          });
          url = `{{ route('admin.orders.index') }}?${params.toString()}`;
        }

        fetch(url, {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-Alpine-Ajax': '1'
          }
        })
        .then(res => res.json())
        .then(data => {
          this.loading = false;
          if (data.html) {
            const container = document.getElementById('orders-content-container');
            if (container) {
              container.innerHTML = data.html;
              if (window.Alpine && window.Alpine.initTree) {
                window.Alpine.initTree(container);
              }
            }
            if (data.stats) this.stats = data.stats;
            this.selectedOrders = [];
            window.history.pushState(null, '', url);
          }
        })
        .catch(err => {
          this.loading = false;
          console.error('Fetch orders error:', err);
        });
      },

      // Instant AJAX Order Status Update from Table
      updateOrderStatus(orderId, newStatus) {
        const current = this.statusMap[orderId];
        this.statusMap[orderId] = newStatus;

        fetch(`/admin/orders/${orderId}`, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            _method: 'PUT',
            status: newStatus
          })
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            this.statusMap[orderId] = data.status;
            if (window.flash) window.flash(data.message || 'Order status updated.', 'success');
          } else {
            if (current) this.statusMap[orderId] = current;
            if (window.flash) window.flash(data.message || 'Failed to update order status.', 'error');
          }
        })
        .catch(err => {
          if (current) this.statusMap[orderId] = current;
          console.error('Error updating order status:', err);
        });
      },

      // Instant AJAX Fraud Toggle
      toggleFakeStatus(orderId) {
        const current = this.fakeMap[orderId];
        fetch(`/admin/orders/${orderId}/toggle-fake`, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            this.fakeMap[orderId] = data.is_fake;
            if (data.is_fake) {
              this.stats.fake++;
            } else {
              this.stats.fake = Math.max(0, this.stats.fake - 1);
            }
            if (window.flash) window.flash(data.message, 'success');
          }
        })
        .catch(err => {
          console.error('Error toggling fake status:', err);
        });
      },

      // Instant AJAX Delete Order
      deleteOrder(orderId, orderNo) {
        if (!window.showConfirmModal) {
          if (!confirm(`Are you sure you want to delete Order #${orderNo}?`)) return;
        }

        const proceedDelete = () => {
          this.loading = true;
          fetch(`/admin/orders/${orderId}`, {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ _method: 'DELETE' })
          })
          .then(res => {
            this.loading = false;
            this.fetchOrders();
            if (window.flash) window.flash('Order deleted successfully.', 'success');
          })
          .catch(err => {
            this.loading = false;
            console.error('Error deleting order:', err);
          });
        };

        if (window.showConfirmModal) {
          window.showConfirmModal({
            title: `Delete Order #${orderNo}?`,
            text: 'Are you sure you want to delete this order? This action is permanent and cannot be undone.',
            confirmText: 'Delete Order',
            variant: 'danger'
          }).then(confirmed => {
            if (confirmed) proceedDelete();
          });
        } else {
          proceedDelete();
        }
      },

      // Instant AJAX Bulk Actions
      applyBulkAction() {
        if (!this.bulkAction || this.selectedOrders.length === 0) return;

        const actionText = `Apply '${this.bulkAction}' to ${this.selectedOrders.length} selected orders?`;

        const executeBulk = () => {
          this.loading = true;
          const formData = new FormData();
          formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
          formData.append('action', this.bulkAction);
          this.selectedOrders.forEach(id => formData.append('order_ids[]', id));

          fetch(`{{ route('admin.orders.bulkAction') }}`, {
            method: 'POST',
            headers: {
              'X-PJAX': 'true',
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
          })
          .then(res => res.text())
          .then(html => {
            this.loading = false;
            this.selectedOrders = [];
            this.bulkAction = '';
            this.fetchOrders();
            if (window.flash) window.flash('Bulk action executed successfully.', 'success');
          })
          .catch(err => {
            this.loading = false;
            console.error('Bulk action error:', err);
          });
        };

        if (window.showConfirmModal) {
          window.showConfirmModal({
            title: 'Apply Bulk Action',
            text: actionText,
            confirmText: 'Apply',
            variant: 'warning'
          }).then(confirmed => {
            if (confirmed) executeBulk();
          });
        } else {
          executeBulk();
        }
      }
    }
  }
</script>
@endsection
