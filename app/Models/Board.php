<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes; 
class Board extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'owner_id'];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'board_user', 'board_id', 'user_id')
                    ->withTimestamps();
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function hasMember($userId): bool
    {
        return $this->members()->where('user_id', $userId)->exists();
    }

    public function tasksByStatus(string $status)
    {
        return $this->tasks()->where('status', $status)->get();
    }

    public function taskCountByStatus(string $status): int
    {
        return $this->tasks()->where('status', $status)->count();
    }
}
