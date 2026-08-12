<?php

namespace App\Models\Teams;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperTeam
 */
class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function teamUsers(): HasMany
    {
        return $this->hasMany(TeamUser::class, 'team_id', 'id');
    }
}
