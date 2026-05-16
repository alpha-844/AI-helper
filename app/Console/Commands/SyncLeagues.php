<?php

namespace App\Console\Commands;

use App\Enums\Leagues;
use App\Models\League;
use App\Services\ApiFootballService;
use Illuminate\Console\Command;

class SyncLeagues extends Command
{
    protected $signature = 'leagues:sync
                            {--leagues= : Comma-separated list of league codes (e.g. PL,PD,SA). Defaults to Big Five.}';

    protected $description = 'Fetch league information from football-data.org and store/update in the database';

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
            // Validate the code against the enum
            $leagueEnum = Leagues::tryFrom($code);
            if (!$leagueEnum) {
                $this->warn("Unknown league code: {$code}. Valid codes: " . Leagues::allCodes());
                continue;
            }

            $this->info("Fetching competition info for {$leagueEnum->label()} ({$code})...");

            try {
                $data = $this->apiService->getCompetition($code);
            } catch (\Exception $e) {
                $this->error("Failed to fetch {$code}: " . $e->getMessage());
                continue;
            }

            if (empty($data) || !isset($data['code'])) {
                $this->warn("No valid data returned for {$code}.");
                continue;
            }

            League::updateOrCreate(
                ['api_league_id' => $data['code']],
                [
                    'name'       => $data['name'],
                    'country'    => $data['area']['name'] ?? null,
                    'logo_url'   => $data['emblem'] ?? null,
                    'fetched_at' => now(),
                ]
            );

            $this->info("Stored league: {$data['name']} ({$data['code']})");
        }

        return Command::SUCCESS;
    }
}