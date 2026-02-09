<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];
    public function users(): HasMany
    {
        return $this->hasMany(ProjectUser::class, 'project_id', 'id');
        //TODO создать проект с юзерами и через тинкер сделать $project = Project::first(); $project->users()->first() вернет ли юзеров?;

    }
    public function boards(): HasMany
    {
        return $this->hasMany(Board::class);
    }
}
