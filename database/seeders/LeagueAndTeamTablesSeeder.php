<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\ApiFootballService;
use App\Models\League;
use App\Models\Team;
use App\Enums\Leagues;

class LeagueAndTeamTablesSeeder extends Seeder
{
    public function run(ApiFootballService $apiService, ?array $leagueIds = null, int $season = 2025): void
    {
        if ($leagueIds === null) {
            $leagueIds = Leagues::allCodes();
        }

        foreach ($leagueIds as $leagueApiId) {

            $response = $apiService->getTeams($leagueApiId);
            
            if (!isset($response['competition']) || !isset($response['teams'])) {
                $this->command->error("Invalid API response for league {$leagueApiId}");
                continue;
            }

            $competitionData = $response['competition'];
            $teamsData = $response['teams'];
            
            // Get country name from the first team's area (if available)
            $countryName = null;
            if (!empty($teamsData) && isset($teamsData[0]['area']['name'])) {
                $countryName = $teamsData[0]['area']['name'];
            }

            // Seed the League
            $league = League::updateOrCreate(
                ['api_league_id' => $competitionData['code']],
                [
                    'name' => $competitionData['name'],
                    'country' => $countryName,
                    'logo_url' => $competitionData['emblem'],
                    'fetched_at' => now(),
                ]
            );

            $this->command->info("Processing " . count($teamsData) . " teams for {$league->name}...");
            
            $count = 0;
            // Seed the Teams
            foreach ($teamsData as $teamInfo) {
                Team::updateOrCreate(
                    ['api_team_id' => $teamInfo['id']],
                    [
                        'league_id'   => $league->id,
                        'name'        => $teamInfo['name'],
                        'logo_url'    => $teamInfo['crest'],
                        'fetched_at'  => now(),
                    ]
                );
                $count++;
            }
            $this->command->info("Stored/updated $count teams for {$league->name}.");
        }
    }
}