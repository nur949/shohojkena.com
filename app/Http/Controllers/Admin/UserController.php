<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends Controller
{
 /**
 * Display a listing of the resource.
 */
 public function index(Request $request)
 {
 $currentUser = auth()->user();

 // Query all users
 $query = User::query();

 // Search filter
 if ($request->filled('search')) {
 $search = $request->input('search');
 $query->where(function($q) use ($search) {
 $q->where('name', 'like', "%{$search}%")
 ->orWhere('email', 'like', "%{$search}%")
 ->orWhere('phone', 'like', "%{$search}%");
 });
 }

 // Role filter
 if ($request->filled('role')) {
 $query->where('role', $request->input('role'));
 }

 // Status filter
 if ($request->filled('status')) {
 $status = $request->input('status') === 'active' ? 1 : 0;
 $query->where('status', $status);
 }

 // Paginate users
 $users = $query->withCount('orders')
 ->latest()
 ->paginate(15)
 ->withQueryString();

 $roles = User::getRoles();

 return view('admin.users.index', compact('users', 'roles', 'currentUser'));
 }

 /**
 * Show the form for creating a new resource.
 */
 public function create()
 {
 $currentUser = auth()->user();

 // Authorization: Only super_admin and admin can create users
 if (!$currentUser->isSuperAdmin() && $currentUser->role !== 'admin') {
 abort(403, 'Unauthorized action.');
 }

 $roles = User::getRoles();
 
 // Remove roles that this user is not allowed to assign
 if (!$currentUser->isSuperAdmin()) {
 unset($roles[User::ROLE_SUPER_ADMIN]);
 unset($roles[User::ROLE_ADMIN]);
 }

 return view('admin.users.create', compact('roles'));
 }

 /**
 * Store a newly created resource in storage.
 */
 public function store(Request $request)
 {
 $currentUser = auth()->user();

 if (!$currentUser->isSuperAdmin() && $currentUser->role !== 'admin') {
 abort(403, 'Unauthorized action.');
 }

 $allowedRoles = [User::ROLE_MANAGER, User::ROLE_CUSTOMER];
 if ($currentUser->isSuperAdmin()) {
 $allowedRoles = array_keys(User::getRoles());
 }

 $request->validate([
 'name' => 'required|string|max:255',
 'email' => 'required|string|email|max:255|unique:users',
 'phone' => 'nullable|string|max:20',
 'password' => 'required|string|min:8|confirmed',
 'role' => 'required|string|in:' . implode(',', $allowedRoles),
 'status' => 'boolean',
 'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:2048',
 'address' => 'nullable|string',
 'city' => 'nullable|string|max:100',
 'postcode' => 'nullable|string|max:20',
 ]);

 $data = [
 'name' => $request->name,
 'email' => $request->email,
 'phone' => $request->phone,
 'password' => Hash::make($request->password),
 'role' => $request->role,
 'is_admin' => in_array($request->role, [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_MANAGER]),
 'status' => $request->has('status'),
 'address' => $request->address,
 'city' => $request->city,
 'postcode' => $request->postcode,
 'country' => 'Bangladesh',
 ];

 if ($request->hasFile('avatar')) {
 $path = optimizeAndUploadImage($request->file('avatar'), 'avatars');
 $data['avatar'] = '/storage/' . $path;
 }

 User::create($data);

 return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
 }

 /**
 * Display the specified resource.
 */
 public function show(User $user)
 {
 $orders = $user->orders()->with('payment')->latest()->take(10)->get();
 $ordersCount = $user->orders()->count();
 $totalSpent = $user->orders()->where('status', 'delivered')->sum('total_amount');
 
 return view('admin.users.show', compact('user', 'orders', 'ordersCount', 'totalSpent'));
 }

 /**
 * Show the form for editing the specified resource.
 */
 public function edit(User $user)
 {
 $currentUser = auth()->user();

 // Authorization checks
 if (!$currentUser->isSuperAdmin()) {
 // Admin cannot edit Super Admin or other Admins
 if ($user->isSuperAdmin() || $user->role === User::ROLE_ADMIN) {
 return redirect()->route('admin.users.index')->with('error', 'You are not authorized to edit this user.');
 }
 }

 $roles = User::getRoles();

 // Remove role choices based on authorization
 if (!$currentUser->isSuperAdmin()) {
 unset($roles[User::ROLE_SUPER_ADMIN]);
 unset($roles[User::ROLE_ADMIN]);
 }

 return view('admin.users.edit', compact('user', 'roles', 'currentUser'));
 }

 /**
 * Update the specified resource in storage.
 */
 public function update(Request $request, User $user)
 {
 $currentUser = auth()->user();

 // Authorization checks
 if (!$currentUser->isSuperAdmin()) {
 // Admin cannot edit Super Admin or other Admins
 if ($user->isSuperAdmin() || $user->role === User::ROLE_ADMIN) {
 abort(403, 'Unauthorized action.');
 }
 }

 // Prevent self-role-change or self-deactivation
 $isSelf = $currentUser->id === $user->id;

 $allowedRoles = [User::ROLE_MANAGER, User::ROLE_CUSTOMER];
 if ($currentUser->isSuperAdmin()) {
 $allowedRoles = array_keys(User::getRoles());
 }

 $request->validate([
 'name' => 'required|string|max:255',
 'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
 'phone' => 'nullable|string|max:20',
 'password' => 'nullable|string|min:8|confirmed',
 'role' => $isSelf ? 'required|string|in:' . $user->role : 'required|string|in:' . implode(',', $allowedRoles),
 'status' => $isSelf ? 'boolean' : 'nullable|boolean',
 'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:2048',
 'address' => 'nullable|string',
 'city' => 'nullable|string|max:100',
 'postcode' => 'nullable|string|max:20',
 ]);

 $data = [
 'name' => $request->name,
 'email' => $request->email,
 'phone' => $request->phone,
 'address' => $request->address,
 'city' => $request->city,
 'postcode' => $request->postcode,
 ];

 // Only update status and role if not editing self
 if (!$isSelf) {
 $data['role'] = $request->role;
 $data['is_admin'] = in_array($request->role, [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_MANAGER]);
 $data['status'] = $request->has('status');
 }

 if ($request->filled('password')) {
 $data['password'] = Hash::make($request->password);
 }

 if ($request->hasFile('avatar')) {
 // Delete old avatar if exists
 if ($user->avatar && !Str::contains($user->avatar, 'default')) {
 $oldPath = str_replace('/storage/', 'public/', $user->avatar);
 Storage::delete($oldPath);
 }

 $path = optimizeAndUploadImage($request->file('avatar'), 'avatars');
 $data['avatar'] = '/storage/' . $path;
 }

 $user->update($data);

 return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
 }

 /**
 * Remove the specified resource from storage.
 */
 public function destroy(User $user)
 {
 $currentUser = auth()->user();

 // Cannot delete self
 if ($currentUser->id === $user->id) {
 return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account.');
 }

 // Authorization checks
 if (!$currentUser->isSuperAdmin()) {
 if ($user->isSuperAdmin() || $user->role === User::ROLE_ADMIN) {
 return redirect()->route('admin.users.index')->with('error', 'You do not have permission to delete this user.');
 }
 }

 // Delete avatar file if exists
 if ($user->avatar && !Str::contains($user->avatar, 'default')) {
 $oldPath = str_replace('/storage/', 'public/', $user->avatar);
 Storage::delete($oldPath);
 }

 $user->delete();

 return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
 }

 /**
 * Toggle status of user (block/unblock)
 */
 public function toggleStatus(User $user)
 {
 $currentUser = auth()->user();

 // Cannot toggle self status
 if ($currentUser->id === $user->id) {
 return response()->json(['success' => false, 'message' => 'You cannot deactivate your own account.'], 400);
 }

 // Authorization checks
 if (!$currentUser->isSuperAdmin()) {
 if ($user->isSuperAdmin() || $user->role === User::ROLE_ADMIN) {
 return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
 }
 }

 $user->status = !$user->status;
 $user->save();

 $statusText = $user->status ? 'activated' : 'suspended';
 return response()->json([
 'success' => true,
 'message' => "User account has been successfully {$statusText}.",
 'active' => $user->status
 ]);
 }
}
