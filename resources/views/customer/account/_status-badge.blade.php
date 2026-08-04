@php
 $statusLabels = [
 'pending' => 'Pending',
 'confirmed' => 'Confirmed',
 'processing' => 'Processing',
 'shipped' => 'Shipped',
 'delivered' => 'Delivered',
 'cancelled' => 'Cancelled',
 ];
 $colors = [
 'pending' => 'bg-amber-100 text-amber-700',
 'confirmed' => 'bg-blue-100 text-blue-700',
 'processing' => 'bg-indigo-100 text-indigo-700',
 'shipped' => 'bg-purple-100 text-purple-700',
 'delivered' => 'bg-emerald-100 text-emerald-700',
 'cancelled' => 'bg-rose-100 text-rose-700',
 ];
 $label = $statusLabels[$order->status] ?? ucfirst($order->status);
 $color = $colors[$order->status] ?? 'bg-stone-100 text-stone-700';
@endphp
<span class="badge {{ $color }}">{{ $label }}</span>
