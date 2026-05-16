<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\ApiFootballService;
use App\Models\League;
use App\Models\Team;
use App\Models\Fixture;
use Carbon\Carbon;
use App\Enums\Leagues;

class FixturesTableSeeder extends Seeder
{
    public function run(ApiFootballService $apiService, ?array $leagueIds = null, int $season = 2024): void
    {
        if ($leagueIds === null) {
            $leagueIds = Leagues::allCodes();
        }

        foreach ($leagueIds as $leagueApiId) {
            $league = League::where('api_league_id', $leagueApiId)->first();
            if (!$league) {
                $this->command->error("League with api_league_id = {$leagueApiId} not found.");
                continue;
            }

            $this->command->info("Fetching fixtures for {$league->name} season {$season}...");

            $fixtures = $apiService->getFixtures($leagueApiId);
            if (empty($fixtures)) {
                $this->command->warn("No fixtures returned for {$league->name}.");
                continue;
            }

            $this->command->info("Processing " . count($fixtures) . " fixtures...");
            $inserted = 0;
            $skipped = 0;

            foreach ($fixtures as $fixtureData) {
                $apiFixtureId = $fixtureData['id'];

                $homeTeam = Team::where('api_team_id', $fixtureData['homeTeam']['id'])->first();
                $awayTeam = Team::where('api_team_id', $fixtureData['awayTeam']['id'])->first();

                if (!$homeTeam || !$awayTeam) {
                    $this->command->warn("Skipping fixture {$apiFixtureId}: team not found in DB.");
                    $skipped++;
                    continue;
                }

                $kickoffTime = Carbon::parse($fixtureData['utcDate']);
                $statusShort = $fixtureData['status'];
                $homeScore = $fixtureData['score']['fullTime']['home'] ?? null;
                $awayScore = $fixtureData['score']['fullTime']['away'] ?? null;

                $matchday = $fixtureData['matchday'] ?? null;

                Fixture::updateOrCreate(
                    ['api_fixture_id' => $apiFixtureId],
                    [
                        'league_id' => $league->id,
                        'home_team_id' => $homeTeam->id,
                        'away_team_id' => $awayTeam->id,
                        'matchday' => $matchday,
                        'kickoff_time' => $kickoffTime,
                        'status' => $statusShort,
                        'home_score' => $homeScore,
                        'away_score' => $awayScore,
                        'fetched_at' => now(),
                    ]
                );
                $inserted++;
            }
            $this->command->info("Done: $inserted fixtures inserted/updated, $skipped skipped for {$league->name}.");
        }
    }
}