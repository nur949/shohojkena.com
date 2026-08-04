<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
 protected $fillable = [
 'user_id',
 'action',
 'subject_type',
 'subject_id',
 'description',
 'properties',
 'ip_address',
 'user_agent',
 ];

 protected $casts = [
 'properties' => 'array',
 ];

 /**
 * Get the user who performed the activity.
 */
 public function user(): BelongsTo
 {
 return $this->belongsTo(User::class);
 }

 /**
 * Get the subject model.
 */
 public function subject()
 {
 return $this->morphTo();
 }
}
