<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
 protected $fillable = ['name', 'label', 'module'];

 /**
 * Get the roles that have this permission.
 */
 public function roles()
 {
 return $this->belongsToMany(User::class, 'role_permissions', 'permission_id', 'role', 'id', 'role');
 }
}
