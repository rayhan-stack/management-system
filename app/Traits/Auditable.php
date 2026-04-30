<?php
namespace App\Traits;


use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;

trait Auditable {
   protected static function bootAuditable() {
      static::created(fn($model) => $model->saveAudit("created"));
      static::deleted(fn($model) => $model->saveAudit("deleted"));
        static::updated(fn($model) => $model->saveAudit("updated"));
  }


    protected function saveAudit($action) {
      if(!Auth::check()) return;

    $newValues = $this->getDirty();
        $oldValues =  array_intersect_key($this->getOriginal(),$newValues);

        if(!$this->id && $action !== "created") return;

    AuditLog::create([
      "user_id" => Auth::id(),
      "action" => $action,
      "entity_type" => get_class($this),
      "entity_id" => $this->id ?? null,
      "old_values" => $action === "created" ? null : $oldValues ,
      "new_values" => $action === "deleted" ? null : $newValues,
    ]);
}
}
