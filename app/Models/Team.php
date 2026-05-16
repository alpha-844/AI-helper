<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_team_id',
        'league_id',
        'name',
        'logo_url',
        'fetched_at',
    ];

    protected $casts = [
        'fetched_at' => 'datetime',
        "league_id" => "integer",
        "api_team_id" => "integer"
    ];

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function homeFixtures()
    {
        return $this->hasMany(Fixture::class, 'home_team_id');
    }

    public function awayFixtures()
    {
        return $this->hasMany(Fixture::class, 'away_team_id');
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'user_favorite_teams');
    }
}