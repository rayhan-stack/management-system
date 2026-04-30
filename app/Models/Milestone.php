<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Milestone extends Model
{
    use HasFactory;
const STATUS_STARTED = "on_started";
const STATUS_PROGRESS = "on_progress";
    const STATUS_COMPLETED = "completed";

    protected $fillable = [
        "title",
        "status",
        "description",
        "start_date",
        "end_date",
        "project_id",
        "parent_id"
    ];

    public function project():BelongsTo {
      return $this->belongsTo(Project::class);

    }

    public function parent():BelongsTo {
      return $this->belongsTo(Milestone::class,"parent_id");
    }

    public function children():HasMany {
      return $this->hasMany(Milestone::class,"parent_id");
    }
}
