@extends('layouts.app')

@section('title', 'Checkout — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
@php
 $freeShippingAbove = getSetting('free_shipping_above', 3000);
 $shippingInside = getSetting('shipping_charge_inside', 60);
 $shippingOutside = getSetting('shipping_charge_outside', 120);
 $subtotalAfterDiscount = $subtotal - $discount;
 $isFreeShipping = $subtotalAfterDiscount >= $freeShippingAbove;
 $currentArea = old('shipping_area', $defaultArea ?? 'inside');
 $whatsappNumber = getSetting('whatsapp_number', '8801739391331');
 $messengerUrl = getSetting('messenger_url', 'https://m.me/shohojkena');
@endphp
<div class="container-app py-8">
 <h1 class="text-2xl md:text-3xl font-bold font-display mb-6">Checkout</h1>

 @if(session()->has('error') || $errors->any())
 <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm font-semibold text-rose-800 space-y-2">
 <div class="flex items-center gap-2.5">
 <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
 </svg>
 <span>Please provide correct information below to complete your order:</span>
 </div>
 <ul class="list-disc pl-8 text-xs space-y-1">
 @if(session()->has('error'))
 <li>{{ session()->get('error') }}</li>
 @endif
 @foreach($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 @endif

 <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="grid lg:grid-cols-[1fr_380px] gap-8">
 @csrf
 <!-- Shipping form -->
 <div class="space-y-6">
 <div class="card p-6">
 <h3 class="font-bold text-lg mb-4">Delivery Information</h3>
 <div class="space-y-4">
 <div>
 <label class="label">Your Full Name *</label>
 <input type="text" name="name" value="{{ old('name', $user ? $user->name : '') }}" class="input" placeholder="Enter your full name" required>
 </div>
 <div>
 <label class="label">Phone Number *</label>
 <input type="text" name="phone" value="{{ old('phone', $user ? $user->phone : '') }}" class="input" placeholder="e.g. 017XXXXXXXX" required>
 </div>
 <div>
 <label class="label">Full Address *</label>
 <textarea name="address" rows="3" class="input" placeholder="Enter your complete delivery address (house no, road no, area, etc.)" required>{{ old('address', $user ? $user->address : '') }}</textarea>
 </div>
 <div>
 <label class="label">Delivery Area *</label>
 <div class="grid grid-cols-2 gap-4">
 <label class="flex items-center gap-2 p-3 border rounded-xl cursor-pointer hover:bg-stone-50 border-stone-200 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50/50 transition-all">
 <input type="radio" name="shipping_area" value="inside" class="text-rose-500 focus:ring-rose-400" @checked($currentArea === 'inside') onchange="updateShippingCharge()">
 <div class="text-sm">
 <p class="font-semibold text-stone-800">Inside Dhaka</p>
 <p class="text-xs text-stone-400">Tk {{ $shippingInside }}</p>
 </div>
 </label>
 <label class="flex items-center gap-2 p-3 border rounded-xl cursor-pointer hover:bg-stone-50 border-stone-200 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50/50 transition-all">
 <input type="radio" name="shipping_area" value="outside" class="text-rose-500 focus:ring-rose-400" @checked($currentArea === 'outside') onchange="updateShippingCharge()">
 <div class="text-sm">
 <p class="font-semibold text-stone-800">Outside Dhaka</p>
 <p class="text-xs text-stone-400">Tk {{ $shippingOutside }}</p>
 </div>
 </label>
 </div>
 </div>
 </div>
 </div>

 <!-- Payment method -->
 <div class="card p-6">
 <h3 class="font-bold text-lg mb-4">Payment Method</h3>
 <div class="space-y-2">
 @php
 $methods = [
 'cod' => ['Cash on Delivery', 'Pay cash upon receiving products', '<svg class="w-5 h-5 text-stone-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'],
 'bkash' => ['bKash', 'Send money to our bKash number', '<svg class="w-5 h-5 text-stone-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>'],
 'nagad' => ['Nagad', 'Send money to our Nagad number', '<svg class="w-5 h-5 text-stone-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>'],
 'bank_transfer' => ['Bank Transfer', 'Transfer funds to our bank account', '<svg class="w-5 h-5 text-stone-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>'],
 ];
 @endphp
 @foreach($methods as $key => $label)
 <label class="flex items-center gap-3.5 p-3.5 border-2 rounded-xl cursor-pointer hover:border-rose-300 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50 transition-all">
 <input type="radio" name="payment_method" value="{{ $key }}" class="text-rose-500 focus:ring-rose-400" @checked(old('payment_method', 'cod') === $key) onchange="togglePaymentFields()">
 {!! $label[2] !!}
 <div>
 <p class="font-semibold text-sm text-stone-800">{{ $label[0] }}</p>
 <p class="text-xs text-stone-400">{{ $label[1] }}</p>
 </div>
 </label>
 @endforeach
 </div>

 <div id="transaction-field" class="mt-4 hidden">
 <label class="label">Transaction ID (Transaction ID) *</label>
 <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" class="input" placeholder="Enter your Transaction ID">
 <p class="text-xs text-stone-400 mt-1">Send money to: <strong>{{ getSetting('site_phone', '01XXXXXXXXX') }}</strong> and enter the Transaction ID above.</p>
 </div>
 </div>

 <div class="card p-6">
 <label class="label">Order Notes (Optional)</label>
 <textarea name="notes" rows="3" class="input" placeholder="Enter any special delivery instructions...">{{ old('notes') }}</textarea>
 </div>
 </div>

 <!-- Order summary -->
 <div class="lg:sticky lg:top-24 h-fit">
 <div class="card p-6">
 <h3 class="font-bold text-lg mb-4">Your Order</h3>
 <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
 @foreach($cartItems as $item)
 <div class="flex gap-3 items-center" id="checkout-cart-item-{{ $item->id }}">
 <div class="w-12 h-12 rounded-lg bg-stone-100 overflow-hidden shrink-0">
 <img src="{{ $item->product->images->first()?->image_path ?? '' }}" class="w-full h-full object-cover">
 </div>
 <div class="flex-1 min-w-0">
 <a href="{{ route('product.show', $item->product->slug) }}" target="_blank" data-url="{{ route('product.show', $item->product->slug) }}" class="product-title-link text-xs font-semibold text-stone-800 hover:text-rose-500 line-clamp-1 mb-1 block">{{ $item->product->name }}</a>
 <div class="flex items-center gap-1">
 <button type="button" onclick="updateCheckoutQty({{ $item->id }}, -1)" class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 text-stone-600 hover:text-rose-500 font-bold text-sm flex items-center justify-center" title="Decrease quantity">−</button>
 <input type="number" min="1" max="{{ $item->product->stock_quantity }}" value="{{ $item->quantity }}" class="w-16 h-8 text-center text-sm font-bold border border-stone-200 rounded-lg focus:border-rose-450 focus:ring-0 bg-white p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none cursor-text select-all" id="qty-{{ $item->id }}" onchange="updateCheckoutQtyDirect({{ $item->id }}, this.value)" onkeydown="if(event.key === 'Enter') { event.preventDefault(); this.blur(); }">
 <button type="button" onclick="updateCheckoutQty({{ $item->id }}, 1)" class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 text-stone-600 hover:text-rose-500 font-bold text-sm flex items-center justify-center" title="Increase quantity">+</button>
 </div>
 </div>
 <div class="flex items-center gap-2">
 <span class="text-sm font-semibold text-stone-800" id="item-subtotal-{{ $item->id }}">{{ formatPrice($item->product->display_price * $item->quantity) }}</span>
 <button type="button" onclick="removeCheckoutItem({{ $item->id }})" class="text-stone-400 hover:text-rose-600 transition-colors p-1.5 rounded-lg hover:bg-rose-50 cursor-pointer" title="Remove {{ $item->product->name }} from checkout">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
 </button>
 </div>
 </div>
 @endforeach
 </div>

 <div class="space-y-2 text-sm border-t border-stone-100 pt-4">
 <div class="flex justify-between text-stone-600"><span>Subtotal</span><span id="checkout-subtotal">{{ formatPrice($subtotal) }}</span></div>
 <div class="flex justify-between {{ $discount > 0 ? '' : 'hidden' }}" style="color: #047857;" id="checkout-discount-row">
 <span>Discount</span>
 <span id="checkout-discount">-{{ formatPrice($discount) }}</span>
 </div>
 <div class="flex justify-between text-stone-600">
 <span>Shipping Charge</span>
 <span id="shipping-charge-display">@if($isFreeShipping) Free @else {{ formatPrice($shipping) }} @endif</span>
 </div>
 </div>
 <div class="flex justify-between font-bold text-lg border-t border-stone-100 pt-4 mt-4">
 <span>Grand Total</span>
 <span class="text-rose-600" id="total-price-display">{{ formatPrice($total) }}</span>
 </div>

 <button type="submit" id="place-order-btn" class="btn-primary w-full mt-5 justify-center btn-lg">Confirm Order</button>

 <div class="relative flex py-4 items-center">
 <div class="flex-grow border-t border-stone-200"></div>
 <span class="flex-shrink mx-3 text-stone-400 text-xs font-semibold uppercase tracking-wider">Or place order directly via chat</span>
 <div class="flex-grow border-t border-stone-200"></div>
 </div>

 <div class="grid grid-cols-2 gap-3">
 <button type="button" id="whatsapp-order-btn" class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold text-sm text-white bg-emerald-700 hover:bg-emerald-800 transition-colors shadow-sm select-none" style="background-color: #047857; color: #ffffff;">
 <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
 <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.739-1.446L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.449 5.549 0 10.061-4.512 10.063-10.062.001-2.69-1.047-5.216-2.951-7.121C16.48 1.517 13.958.468 11.268.468c-5.551 0-10.065 4.513-10.068 10.064-.001 1.848.493 3.64 1.429 5.223L1.616 22l6.43-1.686zM17.51 14.94c-.29-.145-1.713-.845-1.979-.942-.266-.097-.459-.145-.653.145-.193.29-.75.942-.919 1.134-.168.19-.338.212-.627.067-.29-.145-1.223-.45-2.33-1.439-.861-.767-1.443-1.715-1.612-2.005-.169-.29-.018-.447.127-.591.13-.13.29-.338.435-.507.145-.168.193-.29.29-.483.097-.193.048-.361-.024-.507-.072-.145-.653-1.573-.895-2.152-.236-.569-.475-.492-.653-.502-.17-.008-.363-.01-.556-.01-.193 0-.507.072-.773.361-.266.29-1.014.99-1.014 2.415 0 1.425 1.038 2.802 1.182 2.996.145.193 2.04 3.114 4.944 4.369.69.298 1.23.476 1.65.61.694.22 1.326.19 1.825.115.556-.083 1.713-.699 1.953-1.374.24-.675.24-1.253.169-1.374-.072-.121-.266-.19-.556-.335z"/>
 </svg>
 WhatsApp
 </button>
 <button type="button" id="messenger-order-btn" class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold text-sm text-white bg-blue-600 hover:bg-blue-700 transition-colors shadow-sm select-none" style="background-color: #2563eb; color: #ffffff;">
 <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
 <path d="M12 0C5.12 0 0 4.7 0 11.23c0 3.32 1.34 6.3 3.53 8.35v3.9c0 .24.16.45.38.52a.56.56 0 00.17.03c.16 0 .32-.06.44-.18l4.31-3.66c1 .26 2.07.4 3.17.4 6.88 0 12-4.7 12-11.23S18.88 0 12 0zm1.09 14.5L10.3 11.6l-5.11 2.82 5.62-5.96 2.8 2.9 5.1-2.82-5.62 5.96z"/>
 </svg>
 Messenger
 </button>
 </div>
 <p class="text-xs text-stone-400 text-center mt-3 flex items-center justify-center gap-1.5">
 <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
 Your information is completely safe and secure
 </p>
 </div>
 </div>
 </form>
</div>


<script>
 function togglePaymentFields() {
 const checkedEl = document.querySelector('input[name="payment_method"]:checked');
 const selected = checkedEl ? checkedEl.value : 'cod';
 const field = document.getElementById('transaction-field');
 if (field) {
 if (selected === 'bkash' || selected === 'nagad') {
 field.classList.remove('hidden');
 } else {
 field.classList.add('hidden');
 }
 }
 }
 togglePaymentFields();

 let currentSubtotal = {{ $subtotal }};
 let currentDiscount = {{ $discount }};

 function updateShippingCharge() {
 const freeShippingAbove = {{ $freeShippingAbove }};
 const shippingInside = {{ $shippingInside }};
 const shippingOutside = {{ $shippingOutside }};
 const subtotalAfterDiscount = currentSubtotal - currentDiscount;
 const isFreeShipping = subtotalAfterDiscount >= freeShippingAbove;
 
 let shippingCharge = 0;
 if (!isFreeShipping) {
 const checkedAreaEl = document.querySelector('input[name="shipping_area"]:checked');
 const selectedArea = checkedAreaEl ? checkedAreaEl.value : 'inside';
 shippingCharge = selectedArea === 'inside' ? shippingInside : shippingOutside;
 }
 
 const total = subtotalAfterDiscount + shippingCharge;
 
 const shippingDisplay = document.getElementById('shipping-charge-display');
 const totalDisplay = document.getElementById('total-price-display');
 
 if (shippingDisplay) {
 if (shippingCharge === 0) {
 shippingDisplay.textContent = 'Free';
 } else {
 shippingDisplay.textContent = 'Tk ' + shippingCharge.toLocaleString();
 }
 }
 
 if (totalDisplay) {
 totalDisplay.textContent = 'Tk ' + total.toLocaleString();
 }
 }

 function updateCheckoutQty(itemId, change) {
  const input = document.getElementById('qty-' + itemId);
  let qty = parseInt(input.value) + change;
  if (isNaN(qty) || qty < 1) {
  removeCheckoutItem(itemId);
  return;
  }
  const max = parseInt(input.getAttribute('max')) || 999;
  if (qty > max) {
  qty = max;
  window.flash('Only ' + max + ' items available in stock.', 'error');
  }
  input.value = qty;
  sendCheckoutQtyUpdate(itemId, qty);
  }

  function updateCheckoutQtyDirect(itemId, value) {
  const input = document.getElementById('qty-' + itemId);
  let qty = parseInt(value);
  if (isNaN(qty) || qty < 1) {
  removeCheckoutItem(itemId);
  return;
  }
  const max = parseInt(input.getAttribute('max')) || 999;
  if (qty > max) {
  qty = max;
  window.flash('Only ' + max + ' items available in stock.', 'error');
  }
  input.value = qty;
  sendCheckoutQtyUpdate(itemId, qty);
  }

  function removeCheckoutItem(itemId) {
    if (typeof window.clearPageCache === 'function') window.clearPageCache();
    fetch('{{ url('/') }}/cart/remove/' + itemId, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        const itemEl = document.getElementById('checkout-cart-item-' + itemId);
        if (itemEl) {
          itemEl.remove();
        }

        // Update global JS variables
        currentSubtotal = data.subtotal_raw !== undefined ? data.subtotal_raw : parseFloat(data.subtotal.replace(/[^0-9.]/g, ''));
        currentDiscount = data.discount_raw !== undefined ? data.discount_raw : parseFloat(data.discount || 0);

        // Update DOM elements
        const subtotalEl = document.getElementById('checkout-subtotal');
        if (subtotalEl) subtotalEl.textContent = data.subtotal;

        const discountRow = document.getElementById('checkout-discount-row');
        const discountEl = document.getElementById('checkout-discount');
        if (currentDiscount > 0) {
          if (discountEl) discountEl.textContent = '-' + data.discount_formatted;
          if (discountRow) discountRow.classList.remove('hidden');
        } else {
          if (discountRow) discountRow.classList.add('hidden');
        }

        updateShippingCharge();

        // Update header cart badge
        if (typeof window.updateCartBadge === 'function') {
          window.updateCartBadge(data.cart_count);
        }
        const cartBadge = document.querySelector('a[href*="cart"] span.absolute');
        if (cartBadge) {
          cartBadge.textContent = data.cart_count;
          cartBadge.style.display = data.cart_count > 0 ? 'flex' : 'none';
        }

        // Check remaining items count
        const remainingItems = document.querySelectorAll('[id^="checkout-cart-item-"]');
        if (data.cart_count === 0 || remainingItems.length === 0) {
          window.location.href = '{{ route('cart.index') }}';
        } else {
          if (typeof window.flash === 'function') {
            window.flash('Item removed from order.', 'success');
          }
        }
      }
    })
    .catch(err => {
      console.error('Error removing checkout item:', err);
      if (typeof window.flash === 'function') {
        window.flash('Failed to remove item.', 'error');
      }
    });
  }

  function sendCheckoutQtyUpdate(itemId, qty) {
    if (typeof window.clearPageCache === 'function') window.clearPageCache();
    const input = document.getElementById('qty-' + itemId);
    fetch('{{ url('/') }}/cart/' + itemId, {
      method: 'POST',
      headers: { 
        'Content-Type': 'application/json', 
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 
        'X-HTTP-Method-Override': 'PUT',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ quantity: qty })
    })
    .then(r => {
      if (!r.ok) {
        return r.json().then(err => { throw err; });
      }
      return r.json();
    })
    .then(data => {
      if (data.success) {
        input.value = qty;
        
        // Update item subtotal
        const itemSubtotal = document.getElementById('item-subtotal-' + itemId);
        if (itemSubtotal) {
          itemSubtotal.textContent = data.item_subtotal;
        }
        
        // Update global JS variables
        currentSubtotal = data.subtotal_raw !== undefined ? data.subtotal_raw : parseFloat(data.subtotal.replace(/[^0-9.]/g, ''));
        currentDiscount = data.discount_raw !== undefined ? data.discount_raw : parseFloat(data.discount || 0);
        
        // Update DOM text contents
        const subtotalEl = document.getElementById('checkout-subtotal');
        if (subtotalEl) subtotalEl.textContent = data.subtotal;
        
        const discountRow = document.getElementById('checkout-discount-row');
        const discountEl = document.getElementById('checkout-discount');
        if (currentDiscount > 0) {
          if (discountEl) discountEl.textContent = '-' + data.discount_formatted;
          if (discountRow) discountRow.classList.remove('hidden');
        } else {
          if (discountRow) discountRow.classList.add('hidden');
        }
        
        // Update shipping and total based on shipping area selected
        updateShippingCharge();
        
        // Update header/nav badges
        if (typeof window.updateCartBadge === 'function') {
          window.updateCartBadge(data.cart_count);
        }
        const cartBadge = document.querySelector('a[href*="cart"] span.absolute');
        if (cartBadge) {
          cartBadge.textContent = data.cart_count;
          cartBadge.style.display = data.cart_count > 0 ? 'flex' : 'none';
        }
      }
    })
    .catch(err => {
      window.flash(err.message || 'Error occurred updating cart', 'error');
    });
  }
</script>

<script>
 let pendingChatPlatform = null;

 function initCheckout() {
 // Initial live update of shipping charge on page load
 updateShippingCharge();

 const nameInput = document.querySelector('input[name="name"]');
 const emailInput = document.getElementById('checkout-email-input');
 const phoneInput = document.querySelector('input[name="phone"]');
 const addressInput = document.querySelector('textarea[name="address"]');
 const shippingAreaInput = document.getElementsByName('shipping_area');
 const paymentMethodInput = document.getElementsByName('payment_method');
 const notesInput = document.querySelector('textarea[name="notes"]');

 let timeoutId;

 function saveAbandonedLead() {
 let shippingArea = 'inside';
 for (let radio of shippingAreaInput) {
 if (radio.checked) shippingArea = radio.value;
 }

 let paymentMethod = 'cod';
 for (let radio of paymentMethodInput) {
 if (radio.checked) paymentMethod = radio.value;
 }

 const data = {
 name: nameInput ? nameInput.value : '',
 email: emailInput ? emailInput.value : '',
 phone: phoneInput ? phoneInput.value : '',
 address: addressInput ? addressInput.value : '',
 shipping_area: shippingArea,
 payment_method: paymentMethod,
 notes: notesInput ? notesInput.value : ''
 };

 if (data.name.trim().length > 1 || data.phone.trim().length > 2) {
 fetch('{{ route('checkout.abandonedLead') }}', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'Accept': 'application/json',
 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
 },
 body: JSON.stringify(data)
 })
 .then(res => res.json())
 .then(data => {
 console.log('Draft checkout synced:', data);
 })
 .catch(err => console.error('Error syncing draft checkout:', err));
 }
 }

 if (nameInput) nameInput.addEventListener('input', () => {
 clearTimeout(timeoutId);
 timeoutId = setTimeout(saveAbandonedLead, 2000);
 });
 if (emailInput) emailInput.addEventListener('input', () => {
 clearTimeout(timeoutId);
 timeoutId = setTimeout(saveAbandonedLead, 2000);
 });
 if (phoneInput) phoneInput.addEventListener('input', () => {
 clearTimeout(timeoutId);
 timeoutId = setTimeout(saveAbandonedLead, 2000);
 });

 [...shippingAreaInput].forEach(radio => {
 radio.addEventListener('change', function() {
 updateShippingCharge();
 saveAbandonedLead();
 });
 });

 [...paymentMethodInput].forEach(radio => {
 radio.addEventListener('change', saveAbandonedLead);
 });

 // Handle Checkout Form Submission via AJAX (Standard, WhatsApp, Messenger)
 const form = document.getElementById('checkout-form');
 if (form) {
 form.addEventListener('submit', function(e) {
 e.preventDefault();
 submitCheckoutAjax(null);
 });
 }

 const waBtn = document.getElementById('whatsapp-order-btn');
 if (waBtn) {
 waBtn.addEventListener('click', function() {
 submitCheckoutAjax('whatsapp');
 });
 }

 const meBtn = document.getElementById('messenger-order-btn');
 if (meBtn) {
 meBtn.addEventListener('click', function() {
 submitCheckoutAjax('messenger');
 });
 }

 window.continueSubmitCheckoutAjax = function(chatPlatform) {
 submitCheckoutAjax(chatPlatform);
 };

 function submitCheckoutAjax(chatPlatform) {
 const btn = document.getElementById('place-order-btn');
 const waBtnEl = document.getElementById('whatsapp-order-btn');
 const meBtnEl = document.getElementById('messenger-order-btn');
 if (!btn) return;
 
 // Trigger HTML5 validation first
 if (!form.reportValidity()) {
 return;
 }

 const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

 // Open a blank window synchronously inside the click context on desktop only to prevent browser popup blockers
 let chatWindow = null;
 if (chatPlatform && !isMobile) {
 chatWindow = window.open('about:blank', '_blank');
 }
 
 const originalBtnHtml = btn.innerHTML;
 const originalWaHtml = waBtnEl ? waBtnEl.innerHTML : '';
 const originalMeHtml = meBtnEl ? meBtnEl.innerHTML : '';
 
 // Disable all buttons and show loading state
 btn.disabled = true;
 if (waBtnEl) waBtnEl.disabled = true;
 if (meBtnEl) meBtnEl.disabled = true;
 
 let loadingText = 'Order process is in progress...';
 if (chatPlatform === 'whatsapp') {
 loadingText = 'Opening WhatsApp...';
 if (waBtnEl) waBtnEl.innerHTML = `
 <svg class="animate-spin h-4 w-4 text-white inline-block mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 ` + originalWaHtml;
 } else if (chatPlatform === 'messenger') {
 loadingText = 'Opening Messenger...';
 if (meBtnEl) meBtnEl.innerHTML = `
 <svg class="animate-spin h-4 w-4 text-white inline-block mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 ` + originalMeHtml;
 }
 
 btn.innerHTML = `
 <svg class="animate-spin h-5 w-5 text-white inline-block mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
 <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
 <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
 </svg>
 ${loadingText}
 `;
 
 const formData = new FormData(form);
 // Ensure payment method is cod for chat checkout since it's manual
 if (chatPlatform) {
 formData.set('payment_method', 'cod');
 }
 
 fetch(form.action, {
 method: 'POST',
 headers: {
 'Accept': 'application/json',
 'X-Requested-With': 'XMLHttpRequest',
 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
 },
 body: formData
 })
 .then(response => {
 if (!response.ok) {
 return response.json().then(err => { throw err; });
 }
 return response.json();
 })
 .then(data => {
 if (data.success && data.redirect) {
 const name = (document.querySelector('input[name="name"]')?.value || '').trim();
 const phone = (document.querySelector('input[name="phone"]')?.value || '').trim();
 const address = (document.querySelector('textarea[name="address"]')?.value || '').trim();
 const orderNo = data.order_no || '';
 
 let itemsText = '';
 document.querySelectorAll('.flex.gap-3.items-center').forEach(itemEl => {
 const titleEl = itemEl.querySelector('.product-title-link') || itemEl.querySelector('p.text-xs.font-semibold');
 const qtyInput = itemEl.querySelector('input[type="number"]');
 if (titleEl && qtyInput) {
 const itemName = titleEl.textContent.trim();
 const itemUrl = titleEl.getAttribute('data-url') || titleEl.href || '';
 itemsText += `- ${itemName} x ${qtyInput.value}${itemUrl ? '\n Link: ' + itemUrl : ''}\n`;
 }
 });
 
 const totalText = (document.getElementById('total-price-display')?.textContent || '').trim();

 if (chatPlatform === 'whatsapp') {
 let whatsappNum = "{{ $whatsappNumber }}".replace(/[^0-9]/g, '');
 if (whatsappNum.startsWith('0')) {
 whatsappNum = '88' + whatsappNum;
 }
 
 const message = `Hello, I have placed an order.\n\n${orderNo ? '*Order Number:* ' + orderNo + '\n' : ''}*Name:* ${name}\n*Phone:* ${phone}\n*Address:* ${address}\n\n*Products:*\n${itemsText}*Grand Total:* ${totalText}\n\nThank you!`;
 const waUrl = `https://wa.me/${whatsappNum}?text=${encodeURIComponent(message)}`;
 
 sessionStorage.setItem('chat_platform', 'whatsapp');
 sessionStorage.setItem('chat_url', waUrl);
 sessionStorage.setItem('chat_message', message);
 if (orderNo) sessionStorage.setItem('chat_order_no', orderNo);

 if (chatWindow) {
 try { chatWindow.location.href = waUrl; } catch(e) {}
 } else if (!isMobile) {
 try { window.open(waUrl, '_blank'); } catch(e) {}
 }
 
 window.location.href = data.redirect;
 } else if (chatPlatform === 'messenger') {
 const messengerUrl = "{{ $messengerUrl }}";
 const message = `Hello, I have submitted an order via Messenger.\n\n${orderNo ? 'Order Number: ' + orderNo + '\n' : ''}Name: ${name}\nPhone: ${phone}\nAddress: ${address}\n\nProducts:\n${itemsText}Grand Total: ${totalText}\n\nThank you!`;
 
 sessionStorage.setItem('chat_platform', 'messenger');
 sessionStorage.setItem('chat_url', messengerUrl);
 sessionStorage.setItem('chat_message', message);
 if (orderNo) sessionStorage.setItem('chat_order_no', orderNo);

 if (navigator.clipboard && navigator.clipboard.writeText) {
 navigator.clipboard.writeText(message).catch(e => console.error("Clipboard copy error", e));
 }

 if (chatWindow) {
 try { chatWindow.location.href = messengerUrl; } catch(e) {}
 } else if (!isMobile) {
 try { window.open(messengerUrl, '_blank'); } catch(e) {}
 }

 window.location.href = data.redirect;
 } else {
 if (chatWindow) chatWindow.close();
 window.location.href = data.redirect;
 }
 } else {
 if (chatWindow) chatWindow.close();
 window.flash(data.message || 'Error completing order.', 'error');
 resetBtnStates();
 }
 })
 .catch(err => {
 if (chatWindow) chatWindow.close();
 resetBtnStates();
 
 if (err.errors) {
 const errorMessages = Object.values(err.errors).flat();
 errorMessages.forEach(msg => {
 window.flash(msg, 'error');
 });
 } else {
 window.flash(err.message || 'An error occurred. Please try again.', 'error');
 }
 });
 
 function resetBtnStates() {
 btn.disabled = false;
 btn.innerHTML = originalBtnHtml;
 if (waBtnEl) {
 waBtnEl.disabled = false;
 waBtnEl.innerHTML = originalWaHtml;
 }
 if (meBtnEl) {
 meBtnEl.disabled = false;
 meBtnEl.innerHTML = originalMeHtml;
 }
 }
 }

 const sendOtpBtn = document.getElementById('btn-send-otp');
 if (sendOtpBtn) {
 sendOtpBtn.addEventListener('click', function() {
 sendOtpRequest(null);
 });
 }

 if (emailInput) {
 emailInput.addEventListener('input', function() {
 // Reset verification if email changes
 emailVerified = false;
 const sendOtpBtn = document.getElementById('btn-send-otp');
 const emailStatus = document.getElementById('email-verification-status');
 if (sendOtpBtn) {
 sendOtpBtn.disabled = false;
 sendOtpBtn.innerText = 'Verify Email';
 }
 if (emailStatus) {
 emailStatus.innerText = 'Please verify your email before completing your order.';
 emailStatus.className = 'text-xs mt-1 block text-stone-400';
 }
 emailInput.readOnly = false;
 });
 }
 }

 if (document.readyState === 'loading') {
 document.addEventListener('DOMContentLoaded', initCheckout);
 } else {
 initCheckout();
 }
</script>
@push('scripts')
@if(getSetting('facebook_pixel_id'))
<script>
  if (typeof fbq !== 'undefined') {
    fbq('track', 'InitiateCheckout', {
      value: {{ (float) $subtotal }},
      currency: 'BDT',
      content_ids: @json($cartItems->pluck('product_id')->map(fn($id) => (string)$id)),
      content_type: 'product',
      num_items: {{ $cartItems->sum('quantity') }}
    });
  }
</script>
@endif
@endpush
@endsection
