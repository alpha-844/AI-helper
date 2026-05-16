<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_fixture_id',
        'league_id',
        'home_team_id',
        'away_team_id',
        'matchday',
        'kickoff_time',
        'status',
        'home_score',
        'away_score',
        'fetched_at',
    ];

    protected $casts = [
        'kickoff_time' => 'datetime',
        'fetched_at' => 'datetime',
        "league_id" => "integer",
        "home_team_id" => "integer",
        "away_team_id" => "integer",
        "matchday" => "integer",
        "home_score" => "integer",
        "away_score" => "integer",
    ];

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }
}