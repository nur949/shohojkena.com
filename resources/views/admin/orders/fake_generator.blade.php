@extends('layouts.admin')

@section('title', 'Simulate Sales Orders')
@section('page_title', 'Simulate Sales Orders')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
 
 <div class="mb-6">
 <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Orders List
 </a>
 </div>

 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 space-y-6">
 <div>
 <h2 class="text-lg font-bold text-stone-850">Generate Mock Sales Data</h2>
 <p class="text-xs text-stone-400 mt-1">This tool lets you simulate fake orders to test shipping, analytics, dashboard charts, or layouts.</p>
 </div>

 <form method="POST" action="{{ route('admin.orders.generateFake') }}" class="space-y-4">
 @csrf

 <!-- Count -->
 <div>
 <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-2">Order Count</label>
 <input type="number" name="count" min="1" max="100" value="5" required class="w-full px-3 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500">
 <span class="text-[10px] text-stone-400 mt-1 block">Specify the number of mock orders to create (max 100).</span>
 </div>

 <!-- Status -->
 <div>
 <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-2">Order Status</label>
 <select name="status" required class="w-full px-3 py-2 border border-stone-200 rounded-xl text-sm focus:outline-none focus:border-rose-500">
 <option value="pending">Pending</option>
 <option value="confirmed">Confirmed</option>
 <option value="processing">Processing</option>
 <option value="shipped">Shipped</option>
 <option value="delivered" selected>Delivered</option>
 <option value="cancelled">Cancelled</option>
 </select>
 </div>

 <button type="submit" class="w-full py-2.5 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-sm font-semibold transition-all">
 Simulate Orders
 </button>
 </form>
 </div>

 <!-- Clear Card -->
 <div class="bg-rose-50/20 rounded-2xl border border-rose-100 p-6 space-y-4">
 <div>
 <h3 class="text-sm font-bold text-rose-800">Clear Simulated Data</h3>
 <p class="text-xs text-rose-650/80 mt-1">Delete all simulated fake orders from the database. Real orders will remain untouched.</p>
 </div>

 <form method="POST" action="{{ route('admin.orders.clearFake') }}">
 @csrf
 <button type="submit" onclick="return confirm('Are you sure you want to delete all simulated/fake orders?')" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold transition-all">
 Delete All Fake Orders
 </button>
 </form>
 </div>

</div>
@endsection
