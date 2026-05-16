<?php

namespace App\Services;

use App\Enums\Leagues;
use App\Models\Fixture;
use App\Models\League;
use App\Models\Team;
use App\Enums\FixtureStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ApiFootballService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.api_football.base_url', env('API_FOOTBALL_BASE_URL')), '/');
        $this->apiKey  = config('services.api_football.key', env('API_FOOTBALL_KEY'));
    }

    /**
     * Make a GET request to the football-data.org v4 API.
     *
     * The base URL already includes /v4/competitions/ so endpoints are relative:
     * - '' (empty) + leagueCode → /v4/competitions/PL
     * - leagueCode + '/matches' → /v4/competitions/PL/matches
     * - leagueCode + '/teams'   → /v4/competitions/PL/teams
     */
    protected function request(string $path, array $params = []): array
    {
        $url = $this->baseUrl . '/' . ltrim($path, '/');

        $http = Http::withHeaders([
            'X-Auth-Token' => $this->apiKey,
            'Accept'       => 'application/json',
        ]);

        // Disable SSL verification only in local development
        if (app()->environment('local')) {
            $http = $http->withoutVerifying();
        }

        $response = $http->get($url, $params);

        if ($response->failed()) {
            Log::error("football-data.org request failed [{$response->status()}]: {$url}", [
                'params' => $params,
                'body'   => $response->body(),
            ]);
            throw new Exception("football-data.org request failed [{$response->status()}]: " . $response->body());
        }

        return $response->json() ?? [];
    }

    /**
     * Get teams for a competition.
     * Endpoint: GET /competitions/{code}/teams
     *
     * Returns: { teams: [ { id, name, crest, ... }, ... ] }
     */
    public function getTeams(string $leagueCode): array
    {
        $response = $this->request("{$leagueCode}/teams");
        // Returning the entire json to extract competition data in the seeder
        return $response ?? [];
    }

    /**
     * Get matches (fixtures) for a competition.
     * Endpoint: GET /competitions/{code}/matches
     *
     * Optional filters: status, matchday, season, dateFrom, dateTo
     * Returns: { matches: [ { id, utcDate, status, matchday, homeTeam, awayTeam, score, ... }, ... ] }
     */
    public function getFixtures(string $leagueCode, array $filters = []): array
    {
        $response = $this->request("{$leagueCode}/matches", $filters);
        return $response['matches'] ?? [];
    }

    /**
     * Sync fixtures for a specific league into the database.
     */
    public function syncLeagueFixtures(League $league): void
    {
        Log::info("Syncing fixtures for {$league->name} ({$league->api_league_id})...");

        try {
            $matches = $this->getFixtures($league->api_league_id);
        } catch (Exception $e) {
            Log::error("Failed to fetch matches for {$league->api_league_id}: " . $e->getMessage());
            return;
        }

        if (empty($matches)) {
            Log::warning("No matches returned for {$league->name}.");
            return;
        }

        foreach ($matches as $match) {
            $apiFixtureId = $match['id'];

            // Look up teams by their football-data.org ID
            $homeTeam = Team::where('api_team_id', $match['homeTeam']['id'])->first();
            $awayTeam = Team::where('api_team_id', $match['awayTeam']['id'])->first();

            if (!$homeTeam || !$awayTeam) {
                continue;
            }

            $kickoffTime = Carbon::parse($match['utcDate']);
            $status = $match['status'];
            $homeScore = $match['score']['fullTime']['home'] ?? null;
            $awayScore = $match['score']['fullTime']['away'] ?? null;
            $matchday = $match['matchday'] ?? null;

            Fixture::updateOrCreate(
                ['api_fixture_id' => $apiFixtureId],
                [
                    'league_id'    => $league->id,
                    'home_team_id' => $homeTeam->id,
                    'away_team_id' => $awayTeam->id,
                    'matchday'     => $matchday,
                    'kickoff_time' => $kickoffTime,
                    'status'       => $status,
                    'home_score'   => $homeScore,
                    'away_score'   => $awayScore,
                    'fetched_at'   => now(),
                ]
            );
        }
        
        Log::info("Completed sync for {$league->name}.");
    }

    /**
     * Get paginated fixtures from the database.
     * Automatically syncs if data is older than 60 minutes.
     */
    public function getCachedFixtures(League $league, string $status, int $page, int $perPage)
    {
        $latestFixture = Fixture::where('league_id', $league->id)->latest('fetched_at')->first();

        // Check if fixtures exist and if they are fresh (less than 60 minutes old)
        $isStale = !$latestFixture || $latestFixture->fetched_at->diffInMinutes(now()) > 60;

        if ($isStale) {
            $this->syncLeagueFixtures($league);
        }

        // Build query
        $query = Fixture::with(['homeTeam', 'awayTeam'])
            ->where('league_id', $league->id);

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        // Order: scheduled matches first (kickoff_time ASC), then finished (DESC)
        if ($status === FixtureStatus::SCHEDULED->value || $status === FixtureStatus::TIMED->value) {
            $query->orderBy('kickoff_time', 'asc');
        } else {
            $query->orderBy('kickoff_time', 'desc');
        }

        return $query->paginate($perPage, ['*'], 'page', $page);
    }
}
