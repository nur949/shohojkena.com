@extends('layouts.app')

@section('title', 'Order Successful — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<div class="container-app py-16">
 <div class="max-w-2xl mx-auto text-center">
 <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-500 flex items-center justify-center mx-auto mb-6">
 <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
 </div>
 <h1 class="text-3xl md:text-4xl font-bold font-display mb-3">Order Successful!</h1>
 <p class="text-stone-500 mb-2">Thank you for shopping with us. Your order has been placed successfully.</p>
 <p class="text-stone-800 font-semibold mb-6">Order Number: <span class="text-rose-600">{{ $order->order_no }}</span></p>

 <!-- Chat Order Action Banner (Dynamic based on WhatsApp / Messenger) -->
 <div id="chat-order-banner" class="hidden mb-8"></div>

 <div class="card p-6 text-left mb-6">
 <h3 class="font-bold mb-3">Order Summary</h3>
 <div class="space-y-2 mb-4">
 @foreach($order->orderItems as $item)
 <div class="flex justify-between text-sm">
 <span class="text-stone-600">{{ $item->product->name }} × {{ $item->quantity }}</span>
 <span class="font-semibold">{{ formatPrice($item->subtotal) }}</span>
 </div>
 @endforeach
 </div>
 <div class="flex justify-between font-bold border-t border-stone-100 pt-3">
 <span>Grand Total</span><span class="text-rose-600">{{ formatPrice($order->total) }}</span>
 </div>
 <div class="mt-4 text-sm text-stone-500">
 <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
 <p><strong>Status:</strong> <span class="badge bg-amber-100 text-amber-700">Pending</span></p>
 </div>
 </div>

 <div class="flex flex-col sm:flex-row gap-3 justify-center">
 <a href="{{ route('orders.invoice', $order->order_no) }}" target="_blank" class="btn-outline flex items-center justify-center gap-1 w-full sm:w-auto">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
 Download Invoice 
 </a>
 <a href="{{ route('account.orderShow', $order->order_no) }}" class="btn-outline w-full sm:w-auto">Track Order</a>
 <a href="{{ route('products.index') }}" class="btn-primary w-full sm:w-auto">Continue Shopping</a>
 </div>
 </div>
</div>

@push('scripts')
<script>
 document.addEventListener('DOMContentLoaded', function() {
 const platform = sessionStorage.getItem('chat_platform');
 const url = sessionStorage.getItem('chat_url');
 const msg = sessionStorage.getItem('chat_message');
 const banner = document.getElementById('chat-order-banner');

 if (platform && url && banner) {
 // Clean up session storage after reading
 sessionStorage.removeItem('chat_platform');
 sessionStorage.removeItem('chat_url');
 sessionStorage.removeItem('chat_message');
 sessionStorage.removeItem('chat_order_no');

 banner.classList.remove('hidden');

 if (platform === 'whatsapp') {
 banner.innerHTML = `
 <div class="card p-6 bg-emerald-50 border-2 border-emerald-500 rounded-2xl text-center shadow-md">
 <div class="w-12 h-12 bg-emerald-600 text-white rounded-full flex items-center justify-center mx-auto mb-3">
 <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.739-1.446L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.625 1.449 5.549 0 10.061-4.512 10.063-10.062.001-2.69-1.047-5.216-2.951-7.121C16.48 1.517 13.958.468 11.268.468c-5.551 0-10.065 4.513-10.068 10.064-.001 1.848.493 3.64 1.429 5.223L1.616 22l6.43-1.686zM17.51 14.94c-.29-.145-1.713-.845-1.979-.942-.266-.097-.459-.145-.653.145-.193.29-.75.942-.919 1.134-.168.19-.338.212-.627.067-.29-.145-1.223-.45-2.33-1.439-.861-.767-1.443-1.715-1.612-2.005-.169-.29-.018-.447.127-.591.13-.13.29-.338.435-.507.145-.168.193-.29.29-.483.097-.193.048-.361-.024-.507-.072-.145-.653-1.573-.895-2.152-.236-.569-.475-.492-.653-.502-.17-.008-.363-.01-.556-.01-.193 0-.507.072-.773.361-.266.29-1.014.99-1.014 2.415 0 1.425 1.038 2.802 1.182 2.996.145.193 2.04 3.114 4.944 4.369.69.298 1.23.476 1.65.61.694.22 1.326.19 1.825.115.556-.083 1.713-.699 1.953-1.374.24-.675.24-1.253.169-1.374-.072-.121-.266-.19-.556-.335z"/></svg>
 </div>
 <h3 class="text-lg font-bold text-emerald-900 mb-1">Send Order Message on WhatsApp</h3>
 <p class="text-xs text-emerald-700 mb-4">Your order has been placed successfully. Click the button below to send a message on WhatsApp:</p>
 <a href="${url}" target="_blank" id="btn-open-wa" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md transition-all">
 Open WhatsApp & Send Message
 </a>
 </div>
 `;
 // Attempt direct auto open if allowed
 try { window.location.href = url; } catch(e) {}
 } else if (platform === 'messenger') {
 banner.innerHTML = `
 <div class="card p-6 bg-blue-50 border-2 border-blue-500 rounded-2xl text-center shadow-md">
 <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto mb-3">
 <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.12 0 0 4.7 0 11.23c0 3.32 1.34 6.3 3.53 8.35v3.9c0 .24.16.45.38.52a.56.56 0 00.17.03c.16 0 .32-.06.44-.18l4.31-3.66c1 .26 2.07.4 3.17.4 6.88 0 12-4.7 12-11.23S18.88 0 12 0zm1.09 14.5L10.3 11.6l-5.11 2.82 5.62-5.96 2.8 2.9 5.1-2.82-5.62 5.96z"/></svg>
 </div>
 <h3 class="text-lg font-bold text-blue-900 mb-1">Send Order Details on Messenger</h3>
 <p class="text-xs text-blue-700 mb-3">Copy order details and paste them into Messenger:</p>
 
 <div class="bg-white p-3 rounded-xl border border-blue-200 text-left text-xs font-sans text-stone-700 mb-4 whitespace-pre-wrap max-h-32 overflow-y-auto" id="msg-preview">${msg || ''}</div>
 
 <div class="flex flex-col sm:flex-row gap-3 justify-center">
 <button type="button" id="btn-copy-msg" class="inline-flex items-center justify-center gap-1.5 px-5 py-3 bg-stone-800 hover:bg-stone-900 text-white font-bold rounded-xl text-xs transition-all">
 Copy Details 
 </button>
 <a href="${url}" target="_blank" class="inline-flex items-center justify-center gap-1.5 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs shadow-md transition-all">
 Open Messenger
 </a>
 </div>
 </div>
 `;
 
 const copyBtn = document.getElementById('btn-copy-msg');
 if (copyBtn && msg) {
 copyBtn.addEventListener('click', function() {
 if (navigator.clipboard && navigator.clipboard.writeText) {
 navigator.clipboard.writeText(msg).then(() => {
 window.flash('Order details copied!', 'success');
 }).catch(() => {
 window.flash('Failed to copy.', 'error');
 });
 }
 });
 }
 }
 }
 });
</script>

@if(getSetting('facebook_pixel_id'))
<script>
  if (typeof fbq !== 'undefined') {
    fbq('track', 'Purchase', {
      value: {{ (float) $order->total }},
      currency: 'BDT',
      content_type: 'product',
      content_ids: @json($order->orderItems->pluck('product_id')->map(fn($id) => (string)$id)),
      num_items: {{ $order->orderItems->sum('quantity') }},
      order_id: '{{ $order->order_no }}'
    });
  }
</script>
@endif
@endpush
@endsection
