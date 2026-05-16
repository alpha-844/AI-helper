<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Create 10 random users
        User::factory(10)->create();

        // Create admin user only if it doesn't already exist
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email'    => 'admin@matchmind.local',
                'password' => bcrypt('admin123'),
                'role'     => 'admin',
                'total_points' => 0,
                'profile_pic_path' => null,
            ]
        );
    }
}
