<?php

namespace Database\Seeders;
use App\Enums\Leagues;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public bool $seedApiData = true;

    public function run(): void
    {
        if ($this->seedApiData) {
            $leagueIds = Leagues::allCodes();
            $season = 2025;
            $this->callWith(LeagueAndTeamTablesSeeder::class, ['leagueIds' => $leagueIds, 'season' => $season]);
            //$this->callWith(FixturesTableSeeder::class, ['leagueIds' => $leagueIds, 'season' => $season]);
        }

        $this->call(UsersTableSeeder::class);
        $this->call(UserFavoriteTeamsTableSeeder::class);
        $this->call(PredictionsTableSeeder::class);
        $this->call(SessionsTableSeeder::class);
        //$this->call(StandingsCacheTableSeeder::class);
    }
}