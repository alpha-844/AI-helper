<?php

namespace Database\Factories;

use App\Models\Prediction;
use App\Models\User;
use App\Models\Fixture;
use Illuminate\Database\Eloquent\Factories\Factory;

class PredictionFactory extends Factory
{
    protected $model = Prediction::class;

    public function definition()
    {
        return [
            // 'user_id' => User::inRandomOrder()->first()->id,
            // 'fixture_id' => Fixture::inRandomOrder()->first()->id,
            'predicted_home' => $this->faker->numberBetween(0, 5),
            'predicted_away' => $this->faker->numberBetween(0, 5),
            'points_earned' => 0,
            'result' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    // State for a scored prediction (points already calculated)
    public function scored($points)
    {
        return $this->state(fn (array $attributes) => [
            'points_earned' => $points,
            'result' => $this->faker->randomElement(['win', 'draw', 'loss']),
        ]);
    }
}