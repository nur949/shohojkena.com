@extends('layouts.app')

@section('title', 'Shopping Cart — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<div class="container-app py-8">
 <h1 class="text-2xl md:text-3xl font-bold font-display mb-6">Shopping Cart</h1>

 @if($cartItems->isEmpty())
 <div class="text-center py-20 card">
 <div class="flex justify-center text-stone-300 mb-4">
 <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
 </div>
 <h3 class="text-xl font-bold text-stone-800 mb-2">Your cart is empty</h3>
 <p class="text-stone-500 mb-4">Your cart is empty.</p>
 <a href="{{ route('products.index') }}" class="btn-primary">Continue Shopping</a>
 </div>
 @else
 <div class="grid lg:grid-cols-[1fr_360px] gap-8">
 <!-- Items -->
 <div class="space-y-3">
 @foreach($cartItems as $item)
 <div class="card p-4 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between transition-all duration-300" id="cart-item-{{ $item->id }}">
 <div class="flex gap-4 items-center w-full sm:w-auto">
 <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg overflow-hidden bg-stone-100 shrink-0">
 <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
 </div>
 <div class="flex-1 min-w-0">
 <a href="{{ route('product.show', $item->product->slug) }}" class="font-semibold text-stone-800 hover:text-rose-500 line-clamp-2 text-sm">{{ $item->product->name }}</a>
 <p class="text-xs text-stone-400">{{ $item->product->brand?->name }}</p>
 <p class="text-rose-600 font-bold mt-1 text-sm sm:text-base">{{ formatPrice($item->product->display_price) }}</p>
 </div>
 </div>
 <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto border-t sm:border-t-0 pt-3 sm:pt-0">
 <div class="flex items-center gap-3">
 <div class="flex items-center border border-stone-200 rounded-full bg-white">
 <button type="button" onclick="updateCartQty({{ $item->id }}, -1)" class="w-8 h-8 text-stone-600 hover:text-rose-500 font-semibold">−</button>
 <input type="number" min="1" max="{{ $item->product->stock_quantity }}" value="{{ $item->quantity }}" class="w-10 text-center text-sm font-bold border-0 p-0 focus:ring-0 bg-transparent [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none cursor-text select-all" id="qty-{{ $item->id }}" onchange="updateCartQtyDirect({{ $item->id }}, this.value)" onkeydown="if(event.key === 'Enter') { event.preventDefault(); this.blur(); }">
 <button type="button" onclick="updateCartQty({{ $item->id }}, 1)" class="w-8 h-8 text-stone-600 hover:text-rose-500 font-semibold">+</button>
 </div>
 <button onclick="removeItem({{ $item->id }}, event)" class="text-xs text-rose-700 hover:text-rose-800 hover:underline font-semibold bg-transparent border-0 cursor-pointer">Delete</button>
 </div>
 <div class="text-right shrink-0">
 <p class="font-bold text-stone-800 text-sm sm:text-base" id="item-subtotal-{{ $item->id }}">{{ formatPrice($item->product->display_price * $item->quantity) }}</p>
 </div>
 </div>
 </div>
 @endforeach

 <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm text-rose-700 hover:text-rose-800 mt-4">
 ← Continue Shopping
 </a>
 </div>

 <!-- Summary -->
 <div class="lg:sticky lg:top-24 h-fit">
 <div class="card p-6 bg-white shadow-sm border border-stone-150/40">
 <h3 class="font-bold text-lg mb-4 text-stone-850">Order Summary</h3>

 <!-- Coupon Container -->
 <div id="coupon-container">
 @if(session('coupon'))
 <form action="{{ route('cart.removeCoupon') }}" method="POST" class="mb-4" id="remove-coupon-form" onsubmit="removeCoupon(event)">
 @csrf
 <div class="flex items-center justify-between bg-rose-50 rounded-lg p-2.5 text-sm border border-rose-100">
 <span class="text-rose-700 flex items-center gap-1.5 font-semibold">
 <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
 <span id="coupon-badge-code">{{ session('coupon')->code }}</span> coupon applied
 </span>
 <button type="submit" class="text-rose-700 hover:text-rose-800 hover:underline text-xs font-bold bg-transparent border-0 cursor-pointer">Delete</button>
 </div>
 </form>
 @else
 <form action="{{ route('cart.applyCoupon') }}" method="POST" class="mb-4" id="apply-coupon-form" onsubmit="applyCoupon(event)">
 @csrf
 <label class="label text-stone-500 font-bold text-xs uppercase tracking-wider mb-2 block">Coupon Code</label>
 <div class="flex gap-2">
 <input type="text" name="code" placeholder="Enter Coupon Code" class="input text-sm rounded-xl" value="">
 <button type="submit" class="btn-dark btn-sm rounded-xl">Apply</button>
 </div>
 </form>
 @endif
 </div>

 <div class="space-y-2 text-sm border-t border-stone-100 pt-4" id="summary-details">
 <div class="flex justify-between text-stone-600">
 <span>Subtotal</span>
 <span id="cart-subtotal">{{ formatPrice($subtotal) }}</span>
 </div>
 
 <div class="flex justify-between {{ $discount > 0 ? '' : 'hidden' }}" style="color: #047857;" id="cart-discount-row">
 <span>Discount</span>
 <span id="cart-discount">-{{ formatPrice($discount) }}</span>
 </div>
 
 <div class="flex justify-between text-stone-600">
 <span>Shipping Charge</span>
 <span id="cart-shipping">
 @if($shipping == 0) 
 <span style="color: #047857; font-weight: 700;">Free</span> 
 @else 
 {{ formatPrice($shipping) }} 
 @endif
 </span>
 </div>
 </div>
 <div class="flex justify-between font-bold text-lg border-t border-stone-100 pt-4 mt-4">
 <span>Grand Total</span>
 <span class="text-rose-600" id="cart-total">{{ formatPrice($total) }}</span>
 </div>

 <a href="{{ route('checkout.index') }}" class="btn-primary w-full mt-5 justify-center">Checkout →</a>
 </div>
 </div>
 </div>
 @endif
</div>

<script>
 // 1. Quantity Update AJAX
 function updateCartQty(itemId, change) {
 const input = document.getElementById('qty-' + itemId);
 let qty = parseInt(input.value) + change;
 if (isNaN(qty) || qty < 1) qty = 1;
 const max = parseInt(input.getAttribute('max')) || 999;
 if (qty > max) {
 qty = max;
 window.flash('Only ' + max + ' items available in stock.', 'error');
 }
 input.value = qty;
 sendQtyUpdate(itemId, qty);
 }

 function updateCartQtyDirect(itemId, value) {
 const input = document.getElementById('qty-' + itemId);
 let qty = parseInt(value);
 if (isNaN(qty) || qty < 1) qty = 1;
 const max = parseInt(input.getAttribute('max')) || 999;
 if (qty > max) {
 qty = max;
 window.flash('Only ' + max + ' items available in stock.', 'error');
 }
 input.value = qty;
 sendQtyUpdate(itemId, qty);
 }

 function sendQtyUpdate(itemId, qty) {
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
        // Update input value
        input.value = qty;
        
        // Update item subtotal
        const itemSubtotal = document.getElementById('item-subtotal-' + itemId);
        if (itemSubtotal) {
          itemSubtotal.textContent = data.item_subtotal;
        }
        
        // Update Summary Totals
        updateOrderSummary(data);
        
        // Update badges
        updateCartBadges(data.cart_count);
        if (typeof window.updateCartBadge === 'function') {
          window.updateCartBadge(data.cart_count);
        }

        // Sync drawer if open or initialized
        if (window.cartDrawerInstance && data.drawer_html) {
          window.cartDrawerInstance.updateDrawerHtml(data.drawer_html);
        }
      }
    })
    .catch(err => {
      window.flash(err.message || 'Error occurred updating cart', 'error');
    });
  }

  // 2. Item Removal AJAX
  function removeItem(itemId, event) {
    if (event) event.preventDefault();
    if (!confirm('Are you sure you want to remove this item from the cart?')) return;
    if (typeof window.clearPageCache === 'function') window.clearPageCache();
    
    fetch('{{ url('/') }}/cart/remove/' + itemId, {
      method: 'GET',
      headers: { 
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        // Remove row
        const itemRow = document.getElementById('cart-item-' + itemId);
        if (itemRow) {
          itemRow.style.opacity = '0';
          setTimeout(() => {
            itemRow.remove();
            // If empty reload to trigger blank state view
            if (data.cart_count === 0) {
              window.location.reload();
            }
          }, 300);
        }
        
        // Update Summary Totals
        updateOrderSummary(data);
        
        // Update badges
        updateCartBadges(data.cart_count);
        if (typeof window.updateCartBadge === 'function') {
          window.updateCartBadge(data.cart_count);
        }

        // Sync drawer
        if (window.cartDrawerInstance && data.drawer_html) {
          window.cartDrawerInstance.updateDrawerHtml(data.drawer_html);
        }
        
        // If coupon was invalidated and removed
        if (data.coupon_removed) {
          renderCouponInput();
        }
        
        window.flash(data.message || 'Item removed from cart.', 'success');
      }
    })
    .catch(err => {
      window.flash('Error occurred removing item from cart.', 'error');
    });
  }

 // 3. Apply Coupon AJAX
 function applyCoupon(event) {
 event.preventDefault();
 const form = event.target;
 const codeInput = form.querySelector('input[name="code"]');
 const code = codeInput.value.trim();
 if (!code) return;
 
 fetch(form.action, {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
 'Accept': 'application/json'
 },
 body: JSON.stringify({ code: code })
 })
 .then(r => {
 if (!r.ok) {
 return r.json().then(err => { throw err; });
 }
 return r.json();
 })
 .then(data => {
 if (data.success) {
 updateOrderSummary(data);
 renderAppliedCoupon(data.coupon_code);
 window.flash(data.message || 'Coupon applied successfully!', 'success');
 }
 })
 .catch(err => {
 window.flash(err.message || 'Error occurred applying coupon', 'error');
 });
 }

 // 4. Remove Coupon AJAX
 function removeCoupon(event) {
 event.preventDefault();
 const form = event.target;
 
 fetch(form.action, {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
 'Accept': 'application/json'
 }
 })
 .then(r => r.json())
 .then(data => {
 if (data.success) {
 updateOrderSummary(data);
 renderCouponInput();
 window.flash(data.message || 'Coupon removed.', 'success');
 }
 })
 .catch(err => {
 window.flash('Error occurred removing coupon.', 'error');
 });
 }

 // Helpers for Coupon Templates
 function renderAppliedCoupon(code) {
 const container = document.getElementById('coupon-container');
 container.innerHTML = `
 <form action="{{ route('cart.removeCoupon') }}" method="POST" class="mb-4" id="remove-coupon-form" onsubmit="removeCoupon(event)">
 <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
 <div class="flex items-center justify-between bg-rose-50 rounded-lg p-2.5 text-sm border border-rose-100">
 <span class="text-rose-700 flex items-center gap-1.5 font-semibold">
 <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
 <span>${code}</span> coupon applied
 </span>
 <button type="submit" class="text-rose-700 hover:text-rose-800 hover:underline text-xs font-bold bg-transparent border-0 cursor-pointer">Delete</button>
 </div>
 </form>
 `;
 }
 
 function renderCouponInput() {
 const container = document.getElementById('coupon-container');
 container.innerHTML = `
 <form action="{{ route('cart.applyCoupon') }}" method="POST" class="mb-4" id="apply-coupon-form" onsubmit="applyCoupon(event)">
 <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
 <label class="label text-stone-500 font-bold text-xs uppercase tracking-wider mb-2 block">Coupon Code</label>
 <div class="flex gap-2">
 <input type="text" name="code" placeholder="Enter Coupon Code" class="input text-sm rounded-xl" value="">
 <button type="submit" class="btn-dark btn-sm rounded-xl">Apply</button>
 </div>
 </form>
 `;
 }

 // Helpers for summary totals
 function updateOrderSummary(data) {
 const subtotalEl = document.getElementById('cart-subtotal');
 if (subtotalEl) subtotalEl.textContent = data.subtotal;
 
 const discountRow = document.getElementById('cart-discount-row');
 const discountEl = document.getElementById('cart-discount');
 if (data.discount > 0) {
 if (discountEl) discountEl.textContent = '-' + data.discount_formatted;
 if (discountRow) discountRow.classList.remove('hidden');
 } else {
 if (discountRow) discountRow.classList.add('hidden');
 }
 
 const shippingEl = document.getElementById('cart-shipping');
 if (shippingEl) {
 if (data.shipping === 0 || data.shipping === '0' || data.shipping_formatted === 'Free' || data.shipping_formatted === 'Free') {
 shippingEl.innerHTML = '<span style="color: #047857; font-weight: 700;">Free</span>';
 } else {
 shippingEl.textContent = data.shipping_formatted;
 }
 }
 
 const totalEl = document.getElementById('cart-total');
 if (totalEl) totalEl.textContent = data.total;
 }

 // Helper for badge counts
 function updateCartBadges(count) {
 const cartLinks = document.querySelectorAll('a[href*="cart"]');
 cartLinks.forEach(link => {
 let badge = link.querySelector('span.absolute');
 if (badge) {
 badge.textContent = count;
 badge.style.display = count > 0 ? 'flex' : 'none';
 } else if (count > 0) {
 badge = document.createElement('span');
 if (link.closest('#mobile-bottom-nav')) {
 badge.className = 'absolute -top-1 right-1 bg-rose-500 text-white text-[8px] font-bold w-3.5 h-3.5 rounded-full flex items-center justify-center';
 } else {
 badge.className = 'absolute -top-0.5 -right-0.5 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center';
 }
 badge.textContent = count;
 link.appendChild(badge);
 }
 });
 }
</script>
@endsection
