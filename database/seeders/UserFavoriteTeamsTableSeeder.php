<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Team;
use App\Models\UserFavoriteTeam;
use Illuminate\Support\Facades\DB;

class UserFavoriteTeamsTableSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $teams = Team::all();

        if ($users->isEmpty() || $teams->isEmpty()) {
            return;
        }

        // Create 30 unique favourite relationships
        $created = 0;
        $attempts = 0;
        $maxAttempts = 100; // prevent infinite loop

        while ($created < 30 && $attempts < $maxAttempts) {
            $userId = $users->random()->id;
            $teamId = $teams->random()->id;

            // Use firstOrCreate to avoid duplicates
            $result = UserFavoriteTeam::firstOrCreate([
                'user_id' => $userId,
                'team_id' => $teamId,
            ], [
                'created_at' => now(),
            ]);

            if ($result->wasRecentlyCreated) {
                $created++;
            }

            $attempts++;
        }

        $this->command->info("Created $created unique favorite team relationships.");
    }
}