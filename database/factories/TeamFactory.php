<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\League;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    protected $model = Team::class;

    public function definition(): array
    {
        return [
            'api_team_id' => $this->faker->unique()->numberBetween(1, 99999),
            'league_id'   => League::factory(),
            'name'        => $this->faker->city() . ' FC',
            'logo_url'    => $this->faker->optional()->imageUrl(64, 64),
            'fetched_at'  => now(),
        ];
    }
}
