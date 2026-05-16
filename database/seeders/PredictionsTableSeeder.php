<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Fixture;
use App\Models\Prediction;
use App\Models\PredictionFactory; // not needed, just for clarity

class PredictionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $fixtures = Fixture::all();

        if ($users->isEmpty() || $fixtures->isEmpty()) {
            $this->command->warn('No users or fixtures found. Skipping predictions.');
            return;
        }

        $created = 0;
        $attempts = 0;
        $maxAttempts = 500;

        $this->command->info('Creating 100 unique predictions...');

        while ($created < 100 && $attempts < $maxAttempts) {
            $userId = $users->random()->id;
            $fixtureId = $fixtures->random()->id;

            // Use factory data inside firstOrCreate
            $prediction = Prediction::firstOrCreate(
                ['user_id' => $userId, 'fixture_id' => $fixtureId],
                Prediction::factory()->make([
                    'user_id'    => $userId,
                    'fixture_id' => $fixtureId,
                ])->toArray()
            );

            if ($prediction->wasRecentlyCreated) {
                $created++;
            }

            $attempts++;
        }

        $this->command->info("Created $created unique predictions.");
    }
}