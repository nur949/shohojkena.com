<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
 public function index(Request $request)
 {
 // Total stats
 $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
 $totalOrders = Order::count();
 $totalDelivered = Order::where('status', 'delivered')->count();
 $totalCancelled = Order::where('status', 'cancelled')->count();

 // Top selling products
 $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(order_items.subtotal) as total_sales'))
 ->join('orders', 'order_items.order_id', '=', 'orders.id')
 ->where('orders.status', '!=', 'cancelled')
 ->groupBy('product_id')
 ->orderBy('total_qty', 'desc')
 ->with('product')
 ->take(8)
 ->get();

 // Top customers
 $topCustomers = Order::select('user_id', DB::raw('COUNT(id) as total_orders'), DB::raw('SUM(total) as total_spent'))
 ->where('status', '!=', 'cancelled')
 ->groupBy('user_id')
 ->orderBy('total_spent', 'desc')
 ->with('user')
 ->take(8)
 ->get();

 $driver = DB::connection()->getDriverName();
 $dateFormat = match ($driver) {
 'sqlite' => 'strftime("%Y-%m", created_at)',
 'pgsql' => "to_char(created_at, 'YYYY-MM')",
 'sqlsrv' => "FORMAT(created_at, 'yyyy-MM')",
 default => 'DATE_FORMAT(created_at, "%Y-%m")',
 };

 // Monthly sales report
 $monthlySales = Order::select(
 DB::raw("{$dateFormat} as month_year"),
 DB::raw('SUM(total) as revenue'),
 DB::raw('COUNT(id) as orders_count')
 )
 ->where('status', '!=', 'cancelled')
 ->groupBy('month_year')
 ->orderBy('month_year', 'desc')
 ->get();

 // Stock stats
 $lowStockCount = Product::where('stock_quantity', '<', 5)->count();
 $outOfStockCount = Product::where('stock_quantity', 0)->count();
 $inStockCount = Product::where('stock_quantity', '>=', 5)->count();

 return view('admin.reports.index', compact(
 'totalRevenue', 'totalOrders', 'totalDelivered', 'totalCancelled',
 'topProducts', 'topCustomers', 'monthlySales',
 'lowStockCount', 'outOfStockCount', 'inStockCount'
 ));
 }
}
