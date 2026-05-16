<?php

namespace Database\Factories;

use App\Models\League;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeagueFactory extends Factory
{
    protected $model = League::class;

    public function definition(): array
    {
        return [
            'api_league_id' => $this->faker->unique()->randomElement(['PL', 'SA', 'BL1', 'FL1', 'PD']),
            'name'          => $this->faker->words(2, true) . ' League',
            'country'       => $this->faker->country(),
            'logo_url'      => $this->faker->optional()->imageUrl(64, 64),
            'fetched_at'    => now(),
        ];
    }
}
