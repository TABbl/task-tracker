<?php

namespace App\Models\Projects;

use App\Models\Boards\Board;
use App\Models\Tasks\TaskPriority;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperProject
 */
class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'team_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function projectUsers(): HasMany
    {
        return $this->hasMany(ProjectUser::class, 'project_id', 'id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_users', 'project_id', 'user_id');
    }

    public function boards(): HasMany
    {
        return $this->hasMany(Board::class);
    }

    public function taskPriorities(): HasMany
    {
        return $this->hasMany(TaskPriority::class, 'project_id', 'id');
    }
}
