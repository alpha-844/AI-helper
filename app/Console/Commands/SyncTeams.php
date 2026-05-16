<?php

namespace App\Console\Commands;

use App\Enums\Leagues;
use App\Models\League;
use App\Models\Team;
use App\Services\ApiFootballService;
use Illuminate\Console\Command;

class SyncTeams extends Command
{
    protected $signature = 'teams:sync
                            {--leagues= : Comma-separated list of league codes (e.g. PL,PD,SA). Defaults to Big Five.}';

    protected $description = 'Fetch teams for specified leagues from football-data.org and store them';

    protected ApiFootballService $apiService;

    public function __construct(ApiFootballService $apiService)
    {
        parent::__construct();
        $this->apiService = $apiService;
    }

    public function handle()
    {
        $leaguesOption = $this->option('leagues') ?: Leagues::allCodes();
        $leagueCodes = array_map('trim', explode(',', $leaguesOption));

        foreach ($leagueCodes as $code) {
            $league = League::where('api_league_id', $code)->first();
            if (!$league) {
                $this->error("League with code '{$code}' not found in DB. Run leagues:sync first.");
                continue;
            }

            $this->info("Fetching teams for {$league->name} ({$code})...");

            try {
                $teams = $this->apiService->getTeams($code);
            } catch (\Exception $e) {
                $this->error("Failed to fetch teams for {$code}: " . $e->getMessage());
                continue;
            }

            if (empty($teams)) {
                $this->warn("No teams returned for {$league->name}.");
                continue;
            }

            $count = 0;
            foreach ($teams as $teamData) {
                Team::updateOrCreate(
                    ['api_team_id' => $teamData['id']],
                    [
                        'league_id'  => $league->id,
                        'name'       => $teamData['name'],
                        'logo_url'   => $teamData['crest'] ?? null,
                        'fetched_at' => now(),
                    ]
                );
                $count++;
            }
            $this->info("Stored/updated {$count} teams for {$league->name}.");
        }

        return Command::SUCCESS;
    }
}