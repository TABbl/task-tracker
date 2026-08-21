<?php

namespace App\Models;

use App\Enums\Teams\TeamUserRoleEnum;
use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\Models\Tasks\TaskUser;
use App\Models\Teams\TeamUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @mixin IdeHelperUser
 */
class User extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasFactory, InteractsWithMedia, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'remember_token',
    ];

    public function teamUsers(): HasMany
    {
        return $this->hasMany(TeamUser::class, 'user_id', 'id');
    }

    public function projectUsers(): HasMany
    {
        return $this->hasMany(ProjectUser::class, 'user_id', 'id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_users', 'user_id', 'project_id');
    }

    public function taskUsers(): HasMany
    {
        return $this->hasMany(TaskUser::class, 'user_id', 'id');
    }

    // TODO: remove
    public function isAdmin(): bool
    {
        return $this->role === TeamUserRoleEnum::ADMIN->value;
    }

    // TODO: remove
    public function isManager(): bool
    {
        return $this->role === TeamUserRoleEnum::MANAGER->value;
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(150)
            ->height(150)
            ->sharpen(10)
            ->performOnCollections();
    }
}
