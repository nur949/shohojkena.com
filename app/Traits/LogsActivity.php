<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
 protected static function bootLogsActivity()
 {
 static::created(function (Model $model) {
 static::logModelActivity($model, 'created', 'Created ' . class_basename($model) . ': ' . ($model->name ?? $model->title ?? $model->id));
 });

 static::updated(function (Model $model) {
 // Get dirty changes
 $changes = [];
 foreach ($model->getDirty() as $key => $value) {
 // Skip updated_at and password
 if (in_array($key, ['updated_at', 'password'])) continue;
 $changes[$key] = [
 'old' => $model->getOriginal($key),
 'new' => $value
 ];
 }
 
 if (empty($changes)) return;

 static::logModelActivity($model, 'updated', 'Updated ' . class_basename($model) . ': ' . ($model->name ?? $model->title ?? $model->id), $changes);
 });

 static::deleted(function (Model $model) {
 static::logModelActivity($model, 'deleted', 'Deleted ' . class_basename($model) . ': ' . ($model->name ?? $model->title ?? $model->id));
 });
 }

 protected static function logModelActivity(Model $model, string $action, string $description, array $properties = null)
 {
 if (app()->runningInConsole() && !app()->environment('testing')) {
 return;
 }

 ActivityLog::create([
 'user_id' => auth()->id(),
 'action' => $action,
 'subject_type' => get_class($model),
 'subject_id' => $model->getKey(),
 'description' => $description,
 'properties' => $properties,
 'ip_address' => request()->ip(),
 'user_agent' => request()->userAgent(),
 ]);
 }
}
