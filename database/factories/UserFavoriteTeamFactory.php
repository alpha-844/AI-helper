<?php

namespace Database\Factories;

use App\Models\UserFavoriteTeam;
use App\Models\User;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFavoriteTeamFactory extends Factory
{
    protected $model = UserFavoriteTeam::class;

    public function definition()
    {
        // Note: We do NOT set user_id or team_id here.
        // They will be provided when calling the factory.
        return [
            'created_at' => now(),
        ];

    }
}