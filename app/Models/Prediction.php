<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fixture_id',
        'predicted_home',
        'predicted_away',
        'points_earned',
        'result',
        'created_at',
        'updated_at'
    ];


    protected $casts = [
        "predicted_home" => "integer",
        "predicted_away" => "integer",
        "points_earned" => "integer",
        "user_id" => "integer",
        "fixture_id" => "integer",
        "created_at" => "datetime",
        "updated_at" => "datetime",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fixture()
    {
        return $this->belongsTo(Fixture::class);
    }
}