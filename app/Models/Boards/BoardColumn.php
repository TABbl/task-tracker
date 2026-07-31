<?php

namespace App\Models\Boards;

use App\Models\Tasks\Task;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperBoardColumn
 */
class BoardColumn extends Model
{
    use HasFactory;

    protected $fillable = [
        'board_id',
        'title',
        'order',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = ['order' => 'float'];

    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class, 'board_id', 'id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'board_column_id', 'id');
    }
}
