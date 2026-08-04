<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolePermissionController extends Controller
{
 /**
 * Display a matrix of roles and permissions.
 */
 public function index()
 {
 $roles = User::getRoles();
 
 // We only want to manage permissions for administrative roles
 unset($roles[User::ROLE_CUSTOMER]);

 $permissions = Permission::all()->groupBy('module');

 // Get all role permissions currently set
 $rolePermissions = DB::table('role_permissions')
 ->select('role', 'permission_id')
 ->get()
 ->groupBy('role')
 ->map(function ($items) {
 return $items->pluck('permission_id')->toArray();
 })
 ->toArray();

 return view('admin.roles.index', compact('roles', 'permissions', 'rolePermissions'));
 }

 /**
 * Toggle a specific permission for a role.
 */
 public function toggle(Request $request)
 {
 $request->validate([
 'role' => 'required|string|in:super_admin,admin,manager',
 'permission_id' => 'required|integer|exists:permissions,id',
 ]);

 $role = $request->role;
 $permissionId = $request->permission_id;

 // Prevent modifying super_admin permissions to avoid system lockout
 if ($role === 'super_admin') {
 return response()->json([
 'success' => false,
 'message' => 'Super Admin permissions are locked and cannot be modified.'
 ], 403);
 }

 // Check if role permission exists
 $exists = DB::table('role_permissions')
 ->where('role', $role)
 ->where('permission_id', $permissionId)
 ->exists();

 if ($exists) {
 // Remove permission
 DB::table('role_permissions')
 ->where('role', $role)
 ->where('permission_id', $permissionId)
 ->delete();

 $active = false;
 $message = 'Permission removed successfully.';
 } else {
 // Add permission
 DB::table('role_permissions')->insert([
 'role' => $role,
 'permission_id' => $permissionId
 ]);

 $active = true;
 $message = 'Permission granted successfully.';
 }

 return response()->json([
 'success' => true,
 'message' => $message,
 'active' => $active
 ]);
 }
}
