@extends('layouts.admin')

@section('title', 'Create Order')
@section('page_title', 'Create Order Manually')

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Orders
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden" x-data="orderCreator({
 products: {{ json_encode($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'price' => floatval($p->display_price)])) }},
 shippingInside: {{ getSetting('shipping_charge_inside', 60) }},
 shippingOutside: {{ getSetting('shipping_charge_outside', 120) }},
 freeShippingAbove: {{ getSetting('free_shipping_above', 3000) }}
})">
 <div class="p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-lg font-bold text-stone-800">Create New Order</h2>
 <p class="text-sm text-stone-500">Manually construct an order for a guest or registered customer.</p>
 </div>

 <form method="POST" action="{{ route('admin.orders.store') }}" class="p-6 space-y-8">
 @csrf

 <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
 <!-- Left Column: Customer details & shipping -->
 <div class="lg:col-span-2 space-y-6">
 <!-- Customer Info Section -->
 <div class="card p-6">
 <h3 class="text-sm font-bold text-stone-700 uppercase tracking-wider mb-4 border-b border-stone-100 pb-2">Customer Details</h3>
 
 <div class="space-y-4">
 <div>
 <label class="label">Customer Type</label>
 <div class="flex gap-4 mt-1">
 <label class="flex items-center gap-2 cursor-pointer text-sm">
 <input type="radio" name="customer_type" value="guest" x-model="customerType" class="text-rose-500 focus:ring-rose-400">
 <span>Guest / Unregistered</span>
 </label>
 <label class="flex items-center gap-2 cursor-pointer text-sm">
 <input type="radio" name="customer_type" value="registered" x-model="customerType" class="text-rose-500 focus:ring-rose-400">
 <span>Registered Customer</span>
 </label>
 </div>
 </div>

 <!-- Registered Customer Selector -->
 <div x-show="customerType === 'registered'" x-cloak>
 <label class="label">Select Customer *</label>
 <select name="user_id" class="input" x-model="selectedCustomerId" :required="customerType === 'registered'">
 <option value="">-- Choose Customer --</option>
 @foreach($customers as $c)
 <option value="{{ $c->id }}" data-phone="{{ $c->phone }}" data-address="{{ $c->address }}" data-city="{{ $c->city }}">
 {{ $c->name }} ({{ $c->email }})
 </option>
 @endforeach
 </select>
 </div>

 <!-- Guest Info -->
 <div x-show="customerType === 'guest'" class="grid grid-cols-1 md:grid-cols-2 gap-4" x-cloak>
 <div>
 <label class="label">Customer Full Name *</label>
 <input type="text" name="name" x-model="guestName" class="input" placeholder="e.g. Robin Hood" :required="customerType === 'guest'">
 </div>
 <div>
 <label class="label">Email Address *</label>
 <input type="email" name="email" x-model="guestEmail" class="input" placeholder="e.g. robin@example.com" :required="customerType === 'guest'">
 </div>
 </div>

 <!-- General Contact Fields -->
 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div>
 <label class="label">Phone Number *</label>
 <input type="text" name="phone" x-model="phone" class="input" placeholder="e.g. 017XXXXXXXX" required>
 </div>
 <div>
 <label class="label">Shipping Area *</label>
 <select name="shipping_area" x-model="shippingArea" class="input" required>
 <option value="inside">Inside Dhaka</option>
 <option value="outside">Outside Dhaka</option>
 </select>
 </div>
 </div>

 <div>
 <label class="label">Shipping Address *</label>
 <textarea name="address" x-model="address" rows="3" class="input" placeholder="Full delivery address details..." required></textarea>
 </div>
 </div>
 </div>

 <!-- Products Selection Section -->
 <div class="card p-6">
 <h3 class="text-sm font-bold text-stone-700 uppercase tracking-wider mb-4 border-b border-stone-100 pb-2">Order Products</h3>
 
 <div class="space-y-4">
 <template x-for="(item, index) in items" :key="index">
 <div class="flex flex-col md:flex-row gap-4 items-end border-b border-stone-50 pb-4 last:border-0 last:pb-0">
 <div class="flex-1">
 <label class="label text-xs">Select Product *</label>
 <select :name="`products[${index}][product_id]`" x-model="item.product_id" @change="updateItemPrice(index)" class="input py-2 text-sm" required>
 <option value="">-- Choose Product --</option>
 <template x-for="p in config.products" :key="p.id">
 <option :value="p.id" x-text="`${p.name} ({{ getSetting('currency_symbol', '$') }}${p.price})`"></option>
 </template>
 </select>
 </div>
 <div class="w-full md:w-32">
 <label class="label text-xs">Price</label>
 <input type="text" class="input bg-stone-50 text-stone-500 py-2 text-sm" readonly :value="`{{ getSetting('currency_symbol', '$') }}${item.price}`">
 </div>
 <div class="w-full md:w-28">
 <label class="label text-xs">Quantity *</label>
 <input type="number" :name="`products[${index}][quantity]`" x-model.number="item.quantity" class="input py-2 text-sm" min="1" required>
 </div>
 <div class="w-full md:w-32">
 <label class="label text-xs">Subtotal</label>
 <input type="text" class="input bg-stone-50 text-stone-500 py-2 text-sm font-bold" readonly :value="`{{ getSetting('currency_symbol', '$') }}${(item.price * (item.quantity || 0))}`">
 </div>
 <div class="shrink-0 pb-1">
 <button type="button" @click="removeItem(index)" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Remove row">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
 </button>
 </div>
 </div>
 </template>

 <div class="pt-2">
 <button type="button" @click="addItem()" class="btn-outline py-2 text-xs flex items-center gap-1.5">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
 Add Another Product
 </button>
 </div>
 </div>
 </div>
 </div>

 <!-- Right Column: Settings & Order totals -->
 <div class="space-y-6">
 <!-- Payment details -->
 <div class="card p-6">
 <h3 class="text-sm font-bold text-stone-700 uppercase tracking-wider mb-4 border-b border-stone-100 pb-2">Payment Settings</h3>
 
 <div class="space-y-4">
 <div>
 <label class="label">Payment Method *</label>
 <select name="payment_method" x-model="paymentMethod" class="input" required>
 <option value="cod">Cash On Delivery (COD)</option>
 <option value="bkash">bKash</option>
 <option value="nagad">Nagad</option>
 <option value="bank_transfer">Bank Transfer</option>
 </select>
 </div>
 <div>
 <label class="label">Payment Status *</label>
 <select name="payment_status" x-model="paymentStatus" class="input" required>
 <option value="pending">Pending</option>
 <option value="paid">Paid</option>
 <option value="failed">Failed</option>
 </select>
 </div>
 <div>
 <label class="label">Discount ({{ getSetting('currency_symbol', '$') }})</label>
 <input type="number" name="discount" x-model.number="discount" min="0" class="input" placeholder="0">
 </div>
 <div>
 <label class="label">Custom Shipping (Leave blank for default)</label>
 <input type="number" name="shipping_charge" x-model.number="customShipping" min="0" class="input" placeholder="Calculated automatically">
 </div>
 <div>
 <label class="label">Admin Notes</label>
 <textarea name="notes" x-model="notes" rows="2" class="input" placeholder="Internal or delivery note..."></textarea>
 </div>
 </div>
 </div>

 <!-- Order Calculations Summary -->
 <div class="card p-6 bg-stone-50 border-stone-200">
 <h3 class="text-sm font-bold text-stone-700 uppercase tracking-wider mb-4 border-b border-stone-200 pb-2">Order Calculations</h3>
 
 <div class="space-y-2.5 text-sm text-stone-600">
 <div class="flex justify-between">
 <span>Subtotal:</span>
 <span class="font-bold text-stone-850" x-text="`{{ getSetting('currency_symbol', '$') }}${subtotal}`">{{ getSetting('currency_symbol', '$') }}0.00</span>
 </div>
 <div class="flex justify-between text-rose-500">
 <span>Discount:</span>
 <span class="font-bold" x-text="`-{{ getSetting('currency_symbol', '$') }}${discount || 0}`">-{{ getSetting('currency_symbol', '$') }}0.00</span>
 </div>
 <div class="flex justify-between">
 <span>Shipping Charge:</span>
 <span class="font-bold text-stone-850" x-text="`{{ getSetting('currency_symbol', '$') }}${calculatedShipping}`">{{ getSetting('currency_symbol', '$') }}0.00</span>
 </div>
 <div class="flex justify-between text-base font-bold text-stone-900 border-t border-stone-200 pt-3 mt-3">
 <span>Grand Total:</span>
 <span class="text-rose-600 text-lg" x-text="`{{ getSetting('currency_symbol', '$') }}${total}`">{{ getSetting('currency_symbol', '$') }}0.00</span>
 </div>
 </div>
 </div>

 <!-- Actions -->
 <div class="flex gap-3">
 <a href="{{ route('admin.orders.index') }}" class="btn btn-outline flex-1 py-2.5">Cancel</a>
 <button type="submit" class="btn btn-primary flex-1 py-2.5">Place Order</button>
 </div>
 </div>
 </div>
 </form>
</div>

@push('scripts')
<script>
 document.addEventListener('alpine:init', () => {
 // Watches user selection change to auto populate address fields if customer is registered
 const select = document.querySelector('select[name="user_id"]');
 if (select) {
 select.addEventListener('change', function() {
 const opt = this.options[this.selectedIndex];
 if (opt && opt.value) {
 const phone = opt.getAttribute('data-phone') || '';
 const address = opt.getAttribute('data-address') || '';
 const city = opt.getAttribute('data-city') || '';
 
 const alpineData = Alpine.$data(document.querySelector('[x-data]'));
 if (alpineData) {
 alpineData.phone = phone;
 alpineData.address = address;
 alpineData.shippingArea = (city.toLowerCase().indexOf('outside') !== -1) ? 'outside' : 'inside';
 }
 }
 });
 }
 });

 function orderCreator(config) {
 return {
 config: config,
 customerType: 'guest',
 selectedCustomerId: '',
 guestName: '',
 guestEmail: '',
 phone: '',
 address: '',
 shippingArea: 'inside',
 paymentMethod: 'cod',
 paymentStatus: 'pending',
 discount: 0,
 customShipping: '',
 notes: '',
 
 items: [
 { product_id: '', quantity: 1, price: 0 }
 ],
 
 get subtotal() {
 return this.items.reduce((sum, item) => {
 const price = this.getProductPrice(item.product_id);
 return sum + (price * (item.quantity || 0));
 }, 0);
 },
 
 get calculatedShipping() {
 if (this.customShipping !== '' && this.customShipping !== null) {
 return parseFloat(this.customShipping) || 0;
 }
 const sub = this.subtotal;
 const disc = parseFloat(this.discount) || 0;
 const net = sub - disc;
 if (net >= this.config.freeShippingAbove) return 0;
 return this.shippingArea === 'inside' ? this.config.shippingInside : this.config.shippingOutside;
 },
 
 get total() {
 const sub = this.subtotal;
 const disc = parseFloat(this.discount) || 0;
 const ship = this.calculatedShipping;
 return Math.max(0, sub - disc + ship);
 },
 
 getProductPrice(productId) {
 const p = this.config.products.find(x => x.id == productId);
 return p ? p.price : 0;
 },
 
 addItem() {
 this.items.push({ product_id: '', quantity: 1, price: 0 });
 },
 
 removeItem(index) {
 if (this.items.length > 1) {
 this.items.splice(index, 1);
 }
 },
 
 updateItemPrice(index) {
 const item = this.items[index];
 item.price = this.getProductPrice(item.product_id);
 }
 }
 }
</script>
@endpush
@endsection
