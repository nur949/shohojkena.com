<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
 public function index()
 {
 $totalSales = Order::where('status', '!=', 'cancelled')->where('is_fake', false)->sum('total');
 $totalOrders = Order::where('is_fake', false)->count();
 $totalProducts = Product::count();
 $totalCustomers = User::where('is_admin', false)->count();
 $lowStock = Product::where('stock_quantity', '<', 5)->orderBy('stock_quantity')->take(5)->get();
 
 // Show recent orders but show a warning or badge in view if they are fake (so admin sees them, or we can include them)
 $recentOrders = Order::with('user')->latest()->take(6)->get();

 // Last 7 days sales for chart (excluding cancelled and fake orders)
 $salesData = [];
 for ($i = 6; $i >= 0; $i--) {
 $date = now()->subDays($i);
 $salesData[] = [
 'day' => $date->format('D'),
 'sales' => Order::whereDate('created_at', $date)
 ->where('status', '!=', 'cancelled')
 ->where('is_fake', false)
 ->sum('total'),
 ];
 }

 return view('admin.dashboard', compact(
 'totalSales', 'totalOrders', 'totalProducts', 'totalCustomers',
 'lowStock', 'recentOrders', 'salesData'
 ));
 }
}
