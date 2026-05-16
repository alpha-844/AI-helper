<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'profile_pic_path',
        'total_points',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

  
//     protected $casts = [
//         'total_points' => 'integer',
//         'created_at'   => 'datetime',
//         'updated_at'   => 'datetime',
//     ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'total_points' => 'integer',
            'role' => UserRole::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    // Relationships
     /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class);
    }

    public function favoriteTeams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'user_favorite_teams');
    }


    /**
     * Get the user's primary favourite team (first entry in pivot).
     *
     * @return \App\Models\Team|null
     */
    public function favoriteTeam(): ?Team
    {
        return $this->favoriteTeams()->first();
    }

    public function sessions(): HasMany

    {
        return $this->hasMany(Session::class);
    }
}
