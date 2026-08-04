<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Invoice #{{ $order->order_no }} — ShohojKena</title>
 
 <!-- Google Fonts: Luxury Serif & Modern Sans -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
 
 <!-- Tailwind CSS -->
 <script src="https://cdn.tailwindcss.com"></script>

 <script>
 tailwind.config = {
 theme: {
 extend: {
 colors: {
 brand: {
 pink: '#be185d', /* Deep Luxury Pink */
 rose: '#c27a85', /* Elegant Dusty Rose */
 blush: '#fdf2f4', /* Soft Pastel Blush */
 charcoal: '#1a1a1a'
 }
 },
 fontFamily: {
 sans: ['"Outfit"', 'sans-serif'],
 serif: ['"Playfair Display"', 'serif'],
 }
 }
 }
 }
 </script>

 <style>
 * {
 -webkit-print-color-adjust: exact !important;
 print-color-adjust: exact !important;
 }
 body {
 font-family: 'Outfit', sans-serif;
 background-color: #fcfafb;
 -webkit-font-smoothing: antialiased;
 -moz-osx-font-smoothing: grayscale;
 text-rendering: optimizeLegibility;
 }
 
 .bg-brand-blush {
 background-color: #fdf2f4 !important;
 }
 
 /* A4 Page Setup */
 @page {
 size: A4 portrait;
 margin: 1cm;
 }
 
 @media print {
 html, body {
 background: #fff !important;
 color: #000 !important;
 margin: 0 !important;
 padding: 0 !important;
 height: auto !important;
 min-height: 0 !important;
 }
 .no-print {
 display: none !important;
 }
 .print-container {
 border: 3px double #c27a85 !important;
 box-shadow: none !important;
 margin: 0 !important;
 padding: 40px !important;
 width: 100% !important;
 max-width: 100% !important;
 height: auto !important;
 min-height: 0 !important;
 background-color: #fff !important;
 }
 }
 </style>
</head>
<body class="min-h-screen py-10 flex flex-col items-center">

 <!-- Floating Action Header -->
 <div class="w-full max-w-[800px] mb-4 flex justify-between items-center px-6 no-print">
 <a href="{{ route('home') }}" class="text-sm font-semibold text-stone-600 hover:text-brand-pink transition-colors flex items-center gap-2">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
 Back to Home
 </a>
 <button onclick="downloadPDF()" class="px-5 py-2.5 rounded-lg bg-brand-charcoal hover:bg-brand-pink text-white text-xs font-bold tracking-wider uppercase shadow-md transition-all flex items-center gap-2">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
 Download PDF Invoice
 </button>
 </div>

 <!-- Main A4 Print Container (Luxury Double Border in Dusty Rose) -->
 <div class="print-container w-full max-w-[800px] bg-white border-[3px] border-double border-brand-rose shadow-xl p-10 flex flex-col justify-between min-h-[1123px]">
 
 <div>
 <!-- Invoice Header -->
 <div class="flex justify-between items-start border-b border-stone-200 pb-8">
 <div>
 <!-- Logo / Brand -->
 <span class="text-3xl font-serif font-bold text-brand-charcoal tracking-wide">{{ strtoupper(getSetting('site_name', 'ShohojKena')) }}</span>
 <p class="text-[10px] font-sans font-bold text-brand-pink uppercase tracking-[0.25em] mt-1.5">Premium Cosmetics</p>
 
 <!-- Company Contact Info -->
 <div class="text-xs text-stone-500 mt-6 space-y-1 font-sans">
 <p class="font-bold text-stone-850 font-serif">{{ getSetting('site_name', 'ShohojKena') }} Cosmetics Ltd.</p>
 <p>{{ getSetting('site_address', 'Gulshan, Dhaka, Bangladesh') }}</p>
 <p>Phone: {{ getSetting('site_phone', '+880 1700-000000') }}</p>
 <p>Email: {{ getSetting('site_email', 'support@shohojkena.com') }}</p>
 </div>
 </div>
 
 <div class="text-right">
 <h1 class="text-3xl font-serif font-bold text-brand-charcoal tracking-wider">INVOICE</h1>
 
 <div class="mt-6 space-y-1.5 text-xs text-stone-600 font-sans">
 <p><span class="text-stone-400">Invoice No:</span> <strong class="text-stone-900 font-semibold font-mono">#{{ $order->order_no }}</strong></p>
 <p><span class="text-stone-400">Date:</span> <span class="text-stone-800">{{ $order->created_at->format('M d, Y') }}</span></p>
 <p><span class="text-stone-400">Payment Status:</span> <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">{{ $order->payment_status }}</span></p>
 <p><span class="text-stone-400">Payment Method:</span> <span class="text-stone-850 font-bold uppercase">{{ $order->payment_method }}</span></p>
 </div>
 </div>
 </div>

 <!-- Client Info Block -->
 <div class="grid grid-cols-2 gap-8 py-8 border-b border-stone-200 font-sans text-xs">
 <div>
 <h3 class="text-[10px] font-bold text-brand-rose uppercase tracking-[0.2em] mb-2.5">Billing Information</h3>
 <p class="text-sm font-bold text-brand-charcoal">{{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}</p>
 <p class="text-stone-600 mt-1.5 leading-relaxed">{{ $order->shipping_address['address'] ?? '' }}</p>
 <p class="text-stone-500">{{ $order->shipping_address['city'] ?? '' }}</p>
 <p class="text-stone-700 font-semibold mt-2.5">Phone: <span class="font-normal text-stone-600">{{ $order->shipping_address['phone'] ?? 'N/A' }}</span></p>
 <p class="text-stone-400 mt-0.5 font-mono">Email: {{ $order->shipping_address['email'] ?? 'N/A' }}</p>
 </div>
 <div class="text-right">
 <h3 class="text-[10px] font-bold text-brand-rose uppercase tracking-[0.2em] mb-2.5">Shipping Details</h3>
 <p class="text-stone-800 font-semibold">Standard Shipping</p>
 <p class="text-stone-500 mt-1">Destination: {{ $order->shipping_address['city'] ?? '' }}</p>
 </div>
 </div>

 <!-- Items Table -->
 <div class="py-8">
 <table class="w-full text-left border-collapse font-sans text-xs">
 <thead>
 <tr class="bg-brand-blush border-t border-b border-brand-rose/25 text-stone-700 font-bold uppercase tracking-wider">
 <th class="py-3.5 pl-4 w-12 text-brand-rose/70">#</th>
 <th class="py-3.5 text-brand-rose">Product Description</th>
 <th class="py-3.5 text-right text-brand-rose">Unit Price</th>
 <th class="py-3.5 text-center text-brand-rose">Qty</th>
 <th class="py-3.5 pr-4 text-right text-brand-rose">Amount</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-150 text-stone-700">
 @foreach($order->orderItems as $index => $item)
 <tr class="hover:bg-brand-blush/10">
 <td class="py-5 pl-4 font-mono text-stone-400">
 {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
 </td>
 <td class="py-5">
 <p class="font-semibold text-sm text-brand-charcoal">{{ $item->product->name }}</p>
 <p class="text-[10px] text-stone-400 mt-1 uppercase tracking-wider">SKU: {{ $item->product->sku }} | Brand: {{ $item->product->brand?->name ?? 'ShohojKena' }}</p>
 </td>
 <td class="py-5 text-right font-medium text-stone-600 font-mono">
 {{ formatPrice($item->price) }}
 </td>
 <td class="py-5 text-center text-stone-800">
 {{ $item->quantity }}
 </td>
 <td class="py-5 pr-4 text-right font-bold text-brand-charcoal font-mono">
 {{ formatPrice($item->subtotal) }}
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>

 <!-- Calculations & Footer -->
 <div>
 <!-- Calculations Block -->
 <div class="flex justify-end pt-4 border-t border-stone-250 font-sans">
 <div class="w-64 space-y-2.5 text-xs text-stone-600">
 <div class="flex justify-between items-center px-2">
 <span class="text-stone-400 uppercase tracking-wider text-[10px]">Subtotal:</span>
 <span class="font-bold text-stone-800 font-mono">{{ formatPrice($order->subtotal) }}</span>
 </div>
 @if($order->discount > 0)
 <div class="flex justify-between items-center text-brand-pink px-2">
 <span class="uppercase tracking-wider text-[10px]">Discount:</span>
 <span class="font-medium font-mono">-{{ formatPrice($order->discount) }}</span>
 </div>
 @endif
 <div class="flex justify-between items-center px-2">
 <span class="text-stone-400 uppercase tracking-wider text-[10px]">Shipping Charge:</span>
 <span class="font-bold text-stone-800 font-mono">{{ formatPrice($order->shipping_charge) }}</span>
 </div>
 
 <!-- Grand Total Box -->
 <div class="flex justify-between items-center border-t border-brand-rose pt-3 mt-3 px-2">
 <span class="font-bold text-brand-charcoal uppercase tracking-wider text-[10px]">Total Paid:</span>
 <span class="text-brand-pink text-base font-bold font-mono">{{ formatPrice($order->total) }}</span>
 </div>
 </div>
 </div>

 <!-- Invoice Footer -->
 <div class="border-t border-stone-200 pt-8 mt-12 flex justify-between items-end font-sans">
 <div class="text-[10px] text-stone-400 space-y-1 max-w-[450px]">
 <p class="font-bold text-brand-rose">Thank you for your purchase!</p>
 <p class="leading-relaxed">This invoice confirms your order placement with {{ getSetting('site_name', 'ShohojKena') }}. Please keep this copy for your records. For returns or support, write to {{ getSetting('site_email', 'support@shohojkena.com') }}.</p>
 </div>
 <div class="text-right">
 <div class="w-32 border-b border-brand-rose/40 pb-1.5 mx-auto text-center">
 <span class="font-serif italic text-brand-rose/60 text-xs">{{ getSetting('site_name', 'ShohojKena') }} Quality</span>
 </div>
 <p class="text-[8px] font-sans font-bold text-stone-400 uppercase tracking-widest mt-2">Authorized Seal</p>
 </div>
 </div>
 </div>

 </div>

 <!-- html2pdf.js Bundle CDN -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
 <script>
 function downloadPDF() {
 const element = document.querySelector('.print-container');
 
 // Set dynamic filename based on order number
 const filename = '{{ str_replace(" ", "-", getSetting("site_name", "ShohojKena")) }}-Invoice-{{ $order->order_no }}.pdf';

 // Luxury high-resolution render options
 const opt = {
 margin: [10, 10, 10, 10],
 filename: filename,
 image: { type: 'jpeg', quality: 1.0 },
 html2canvas: { 
 scale: 3, // Premium high-res DPI rendering
 useCORS: true, 
 logging: false,
 letterRendering: true
 },
 jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
 };

 // Direct download bypasses standard print preview sheets
 html2pdf().set(opt).from(element).save();
 }
 </script>
</body>
</html>
