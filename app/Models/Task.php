<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'title',
        'description',
        'status',    // misal: 'todo', 'inprogress', 'done'
        'board_id',  // relasi ke board
        'owner_id',  // optional: siapa yang buat task
    ];

    /**
     * 🔹 Relasi ke Board
     */
    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    /**
     * 🔹 Relasi ke User (optional: siapa yang buat task)
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * 🔹 Helper: cek status task
     */
    public function isTodo(): bool
    {
        return $this->status === 'todo';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'inprogress';
    }

    public function isDone(): bool
    {
        return $this->status === 'done';
    }
}
