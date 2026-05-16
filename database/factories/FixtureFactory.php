<?php

namespace Database\Factories;

use App\Models\Fixture;
use App\Models\League;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class FixtureFactory extends Factory
{
    protected $model = Fixture::class;

    public function definition(): array
    {
        $league = League::factory()->create();

        return [
            'api_fixture_id' => $this->faker->unique()->numberBetween(100000, 999999),
            'league_id'      => $league->id,
            'home_team_id'   => Team::factory()->create(['league_id' => $league->id])->id,
            'away_team_id'   => Team::factory()->create(['league_id' => $league->id])->id,
            'matchday'       => $this->faker->numberBetween(1, 38),
            'kickoff_time'   => now()->addDays(7),
            'status'         => 'NS',
            'home_score'     => null,
            'away_score'     => null,
            'fetched_at'     => now(),
        ];
    }

    /**
     * A finished fixture with scores set.
     */
    public function finished(int $homeScore = 2, int $awayScore = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'status'      => 'FT',
            'kickoff_time' => now()->subDays(1),
            'home_score'  => $homeScore,
            'away_score'  => $awayScore,
        ]);
    }

    /**
     * An upcoming fixture (not started).
     */
    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'      => 'NS',
            'kickoff_time' => now()->addDays(7),
            'home_score'  => null,
            'away_score'  => null,
        ]);
    }
}
