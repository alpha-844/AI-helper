<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\StandingsCache;
use Carbon\Carbon;
use Exception;

class StandingsService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.standing_api.base_url', env('STANDING_API'));
        $this->apiKey  = config('services.standing_api.key', env('API_FOOTBALL_KEY'));
    }

    public function getStandings(string $leagueCode, ?int $season): array
    {
        $currentSeason = $this->getCurrentSeasonStartYear();
        $isCurrentSeason = ($season === null || $season === $currentSeason);

        if ($isCurrentSeason) {
            $cached = StandingsCache::where('league_code', $leagueCode)->first();

            if ($cached !== null) {
                $updatedAt = Carbon::parse($cached->updated_at);
                if (now()->diffInSeconds($updatedAt) < 86400) {
                    $decodedPayload = json_decode($cached->payload, true);
                    if (is_array($decodedPayload)) {
                        return [
                            'cached' => true,
                            'updatedAt' => $cached->updated_at->format('Y-m-d H:i:s'),
                            'data' => $decodedPayload,
                        ];
                    }
                }
            }
        }

        $payload = $this->fetchStandingsFromApi($leagueCode, $season);

        if ($isCurrentSeason) {
            StandingsCache::updateOrCreate(
                ['league_code' => $leagueCode],
                [
                    'payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'updated_at' => now(),
                ]
            );
        }

        return [
            'cached' => false,
            'updatedAt' => now()->format('Y-m-d H:i:s'),
            'data' => $payload,
        ];
    }

    protected function getCurrentSeasonStartYear(): int
    {
        $year = (int) date('Y');
        $month = (int) date('n');
        return $month >= 7 ? $year : $year - 1;
    }

    protected function fetchStandingsFromApi(string $leagueCode, ?int $season): array
    {
        if (empty($this->baseUrl) || empty($this->apiKey)) {
            throw new Exception('Standings API configuration is missing.');
        }

        $url = rtrim($this->baseUrl, '/') . '/' . rawurlencode($leagueCode) . '/standings';
        $params = [];
        if ($season !== null) {
            $params['season'] = $season;
        }

        $http = Http::withHeaders([
            'X-Auth-Token' => $this->apiKey,
            'Accept' => 'application/json',
        ])->timeout(20);

        if (app()->environment('local')) {
            $http = $http->withoutVerifying();
        }

        $response = $http->get($url, $params);

        if ($response->failed()) {
            throw new Exception('Third-party standings API request failed.');
        }

        $decoded = $response->json();
        if (!is_array($decoded) || !isset($decoded['standings'])) {
            throw new Exception('Invalid standings response payload.');
        }

        return $decoded;
    }
}
