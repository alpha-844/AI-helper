<?php

namespace Database\Factories;

use App\Models\StandingsCache;
use Illuminate\Database\Eloquent\Factories\Factory;

class StandingsCacheFactory extends Factory
{
    protected $model = StandingsCache::class;

    public function definition()
    {
        return [
            'league_code' => $this->faker->unique()->lexify('???'),
            'payload' => json_encode([
                'standings' => [
                    [
                        'rank' => 1,
                        'team' => $this->faker->company(),
                        'points' => $this->faker->numberBetween(0, 100),
                    ],
                ],
            ]),
            'updated_at' => now(),
        ];
    }
}