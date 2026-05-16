<?php

namespace App\Console\Commands;

use App\Enums\Leagues;
use App\Models\Fixture;
use App\Models\League;
use App\Models\Team;
use App\Services\ApiFootballService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SyncFixtures extends Command
{
    protected $signature = 'fixtures:sync
                            {--leagues= : Comma-separated list of league codes (e.g. PL,PD,SA). Defaults to Big Five.}';

    protected $description = 'Fetch matches for specified leagues from football-data.org and update the database';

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

            $this->info("Syncing fixtures for {$league->name} ({$code})...");

            try {
                $this->apiService->syncLeagueFixtures($league);
                $this->info("Done syncing {$league->name}.");
            } catch (\Exception $e) {
                $this->error("Failed to sync matches for {$code}: " . $e->getMessage());
            }
        }

        return Command::SUCCESS;
    }
}