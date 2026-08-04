<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Traits\LogsActivity;

class User extends Authenticatable
{
 /** @use HasFactory<UserFactory> */
 use HasFactory, Notifiable, LogsActivity;

 /**
 * The model's default values for attributes.
 *
 * @var array
 */
 protected $attributes = [
 'status' => true,
 'role' => 'customer',
 'is_admin' => false,
 ];

 /**
 * The attributes that are mass assignable.
 *
 * @var list<string>
 */
 protected $fillable = [
 'name',
 'email',
 'password',
 'phone',
 'address',
 'city',
 'postcode',
 'country',
 'is_admin',
 'role',
 'status',
 'avatar',
 'last_login_at',
 'last_login_ip',
 'google_id',
 'facebook_id',
 'settings',
 ];

 /**
 * The attributes that should be hidden for serialization.
 *
 * @var list<string>
 */
 protected $hidden = [
 'password',
 'remember_token',
 ];

 /**
 * Get the attributes that should be cast.
 *
 * @return array<string, string>
 */
 protected function casts(): array
 {
 return [
 'email_verified_at' => 'datetime',
 'password' => 'hashed',
 'last_login_at' => 'datetime',
 'status' => 'boolean',
 'is_admin' => 'boolean',
 'settings' => 'array',
 ];
 }

 /**
 * Get a specific setting value for the user with fallback to default.
 */
 public function getSetting(string $key, mixed $default = null): mixed
 {
 $settings = $this->settings ?? [];
 return $settings[$key] ?? $default;
 }

 // Role Constants
 const ROLE_SUPER_ADMIN = 'super_admin';
 const ROLE_ADMIN = 'admin';
 const ROLE_MANAGER = 'manager';
 const ROLE_CUSTOMER = 'customer';

 public static function getRoles()
 {
 return [
 self::ROLE_SUPER_ADMIN => 'Super Admin',
 self::ROLE_ADMIN => 'Admin',
 self::ROLE_MANAGER => 'Manager',
 self::ROLE_CUSTOMER => 'Customer',
 ];
 }

 // Helper Methods for Roles
 public function isSuperAdmin()
 {
     return $this->role === self::ROLE_SUPER_ADMIN || ($this->is_admin && ($this->role === self::ROLE_CUSTOMER || empty($this->role)));
 }

 public function isAdmin()
 {
 return $this->is_admin || in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN]);
 }

 public function isManager()
 {
 return $this->role === self::ROLE_MANAGER;
 }

 public function isStaff()
 {
 return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_MANAGER]);
 }

 public function isActive()
 {
 return (bool) $this->status;
 }

 public function isBlocked()
 {
 return !$this->isActive();
 }

 public function hasPermission($permissionName)
 {
 if ($this->isSuperAdmin()) {
 return true;
 }

 // Fallback for legacy tests where is_admin is true but role defaults to customer
 $role = $this->role;
 if ($this->is_admin && $role === 'customer') {
 $role = self::ROLE_ADMIN;
 }

 return \Illuminate\Support\Facades\DB::table('role_permissions')
 ->join('permissions', 'role_permissions.permission_id', '=', 'permissions.id')
 ->where('role_permissions.role', $role)
 ->where('permissions.name', $permissionName)
 ->exists();
 }

 /**
 * Get the user's avatar URL.
 */
 public function getAvatarUrlAttribute(): string
 {
 if (!$this->avatar) {
 return 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($this->email))) . '?d=mp&s=128';
 }

 if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
 return $this->avatar;
 }

 return asset(ltrim($this->avatar, '/'));
 }

 /**
 * Get the user's profile photo URL or default avatar.
 */
 public function getProfilePhotoUrlAttribute(): string
 {
 if (!$this->avatar) {
 return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=F43F5E&background=FFE4E6';
 }

 return $this->avatar_url;
 }

 public function orders()
 {
 return $this->hasMany(Order::class);
 }

 public function wishlists()
 {
 return $this->hasMany(Wishlist::class);
 }

 public function reviews()
 {
 return $this->hasMany(Review::class);
 }

 public function carts()
 {
 return $this->hasMany(Cart::class);
 }
}
