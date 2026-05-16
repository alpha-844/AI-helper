<?php

namespace App\Http\Controllers;

use App\Enums\FixtureStatus;
use App\Models\Fixture;
use App\Models\League;
use App\Services\ApiFootballService;
use Illuminate\Http\Request;

class FixtureApiController extends Controller
{
    /**
     * Get fixtures with filters and pagination.
     * 
     * Query parameters:
     * - league: api_league_id code (default PL = Premier League)
     * - status: SCHEDULED|FINISHED|IN_PLAY|ALL (default SCHEDULED)
     * - page: integer (default 1)
     * - per_page: integer (default 12)
     */
    protected $fixtureService;
    public function __construct(ApiFootballService $fixtureService)
    {
        $this->fixtureService = $fixtureService;
    }
    public function index(Request $request)
    {
        $leagueCode = $request->input('league', 'PL');
        $status = $request->input('status', FixtureStatus::SCHEDULED->value);
        $page = (int) $request->input('page', 1);
        $perPage = (int) $request->input('per_page', 12);

        // Validate league exists
        $league = League::where('api_league_id', $leagueCode)->first();
        if (!$league) {
            return response()->json([
                'error' => 'League not found'
            ], 404);
        }
        
        // Delegate to the service which will intelligently sync from the API if the data is stale
        $fixtures = $this->fixtureService->getCachedFixtures($league, $status, $page, $perPage);

        // Transform for frontend
        $fixturesData = $fixtures->map(function ($fixture) {
            return [
                'fixture_id' => $fixture->api_fixture_id,
                'date' => $fixture->kickoff_time->toISOString(),
                'status' => $fixture->status,
                'home_score' => $fixture->home_score,
                'away_score' => $fixture->away_score,
                'home_team_name' => $fixture->homeTeam->name,
                'home_team_logo' => $fixture->homeTeam->logo_url,
                'away_team_name' => $fixture->awayTeam->name,
                'away_team_logo' => $fixture->awayTeam->logo_url,
                'matchday' => $fixture->matchday,
            ];
        });

        return response()->json([
            'ok' => true,
            'fixtures' => $fixturesData,
            'league_logo' => $league->logo_url,
            'pagination' => [
                'current_page' => $fixtures->currentPage(),
                'total_pages' => $fixtures->lastPage(),
                'total_items' => $fixtures->total(),
            ],
        ]);
    }
}