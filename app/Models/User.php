<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    // Mass assignable fields
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // opsional, jika ingin beda admin/member
    ];

    // Fields tersembunyi saat serialisasi
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting fields otomatis
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Laravel 10+ otomatis hash
    ];

    /**
     * Boards yang user ikuti (member)
     */
    public function boards(): BelongsToMany
    {
        return $this->belongsToMany(Board::class, 'board_user')->withTimestamps();
    }

    /**
     * Boards yang dimiliki user (owner)
     */
    public function ownedBoards(): HasMany
    {
        return $this->hasMany(Board::class, 'owner_id');
    }

    /**
     * Cek apakah user ini anggota board tertentu
     */
    public function isMemberOf(Board $board): bool
    {
        return $this->boards()->where('board_id', $board->id)->exists();
    }
}
