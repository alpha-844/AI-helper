<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Session;

class SessionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        // Create 1 session per user (example)
        foreach ($users as $user) {
            Session::factory()->create([
                'user_id' => $user->id,
            ]);
        }

        // Also create a few expired sessions
        Session::factory(5)->expired()->create([
            'user_id' => $users->random()->id,
        ]);
    }
}