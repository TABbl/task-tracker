<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperProject
 */
class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'team_id'
    ];
    public function users(): HasMany
    {
        return $this->hasMany(ProjectUser::class, 'project_id', 'id');
    }
    public function boards(): HasMany
    {
        return $this->hasMany(Board::class);
    }
}
