<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandingsCache extends Model
{
    use HasFactory;

    protected $table = 'standings_cache';
    public $timestamps = false; // uses updated_at but no created_at

    protected $primaryKey = 'league_code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'league_code',
        'payload',
        'updated_at',
    ];

    protected $casts = [
        'updated_at' => 'datetime',
    ];
}