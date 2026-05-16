<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class UserFavoriteTeam extends Pivot
{
    use HasFactory;

    protected $table = 'user_favorite_teams';
    public $timestamps = false; // only created_at exists, no updated_at

    protected $fillable = [
        'user_id',
        'team_id',
        'created_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}