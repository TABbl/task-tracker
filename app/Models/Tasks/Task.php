<?php

namespace App\Models\Tasks;

use App\Models\Boards\BoardColumn;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperTask
 */
class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'board_column_id',
        'task_priority_id',
        'title',
        'description',
        'is_archived',
        'order',
        'deadline_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = ['is_archived' => 'boolean', 'order' => 'float'];

    public function taskUsers(): HasMany
    {
        return $this->hasMany(TaskUser::class, 'task_id', 'id');
    }

    public function column(): BelongsTo
    {
        return $this->belongsTo(BoardColumn::class, 'board_column_id', 'id');
    }

    public function priority(): BelongsTo
    {
        return $this->belongsTo(TaskPriority::class, 'task_priority_id', 'id');
    }

    public function timers(): HasMany
    {
        return $this->hasMany(TaskTimer::class, 'task_id', 'id');
    }
}
