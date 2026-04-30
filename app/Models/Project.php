<?php

namespace App\Models;

use App\Models\User;
use App\Models\Milestone;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $table = "projects";

    protected $fillable = [
     "name",
     "status",
     "budget",
     "start_date",
     "end_date",
     "pm_id"
    ];

    public function users():BelongsToMany {
     return $this->belongsToMany(User::class,"project_user")->withPivot("role","start_member")->withTimestamps();
    }

    public function manager():BelongsTo {
        return $this->belongsTo(User::class,"pm_id");
    }

    public function milestones():hasMany {
       return $this->hasMany(Milestone::class);
    }

    public function tasks():HasMany {
        return $this->hasMany(Project::class);
    }
}
