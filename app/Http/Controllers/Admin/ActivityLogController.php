<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
 /**
 * Display a listing of the activity logs.
 */
 public function index(Request $request)
 {
 $query = ActivityLog::with('user')->latest();

 // Filter by user
 if ($request->filled('user_id')) {
 $query->where('user_id', $request->user_id);
 }

 // Filter by action
 if ($request->filled('action')) {
 $query->where('action', $request->action);
 }

 // Search in description, IP address or subject type
 if ($request->filled('search')) {
 $search = $request->search;
 $query->where(function ($q) use ($search) {
 $q->where('description', 'like', "%{$search}%")
 ->orWhere('ip_address', 'like', "%{$search}%")
 ->orWhere('subject_type', 'like', "%{$search}%");
 });
 }

 // Filter by date
 if ($request->filled('date')) {
 $query->whereDate('created_at', $request->date);
 }

 $logs = $query->paginate(20)->withQueryString();
 $users = User::whereIn('role', ['super_admin', 'admin', 'manager'])->get();

 return view('admin.activities.index', compact('logs', 'users'));
 }

 /**
 * Clear older activity logs (older than 30 days, or all).
 */
 public function clear(Request $request)
 {
 $request->validate([
 'range' => 'required|in:all,30,90',
 ]);

 if ($request->range === 'all') {
 ActivityLog::truncate();
 $message = 'All activity logs have been cleared successfully.';
 } else {
 $days = (int) $request->range;
 ActivityLog::where('created_at', '<', now()->subDays($days))->delete();
 $message = "Activity logs older than {$days} days have been cleared successfully.";
 }

 return redirect()->route('admin.activities.index')->with('success', $message);
 }
}
