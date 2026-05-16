<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password;

    public function definition()
    {
        return [
            'username' => $this->faker->unique()->userName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'profile_pic_path' => $this->faker->optional()->imageUrl(),
            'total_points' => $this->faker->numberBetween(0, 1000),
            'role' => $this->faker->randomElement(['user', 'admin']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    // Admin state
    public function admin()
    {
        return $this->state(fn (array $attributes) => [
            'username' => 'admin',
            'email' => 'admin@matchmind.local',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'total_points' => 0,
        ]);
    }
}