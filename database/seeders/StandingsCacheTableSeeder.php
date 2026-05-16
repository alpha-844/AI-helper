<?php

namespace Database\Seeders;

use App\Enums\Leagues;
use Illuminate\Database\Seeder;
use App\Models\StandingsCache;

class StandingsCacheTableSeeder extends Seeder
{
    public function run(): void
    {
        // Define specific league codes you want to cache
        $leagueCodes = Leagues::allCodes();

        foreach ($leagueCodes as $code) {
            StandingsCache::firstOrCreate(
                ['league_code' => $code],
                StandingsCache::factory()->make(['league_code' => $code])->toArray()
            );
        }

        $this->command->info('Seeded standings cache for ' . count($leagueCodes) . ' leagues.');
    }
}