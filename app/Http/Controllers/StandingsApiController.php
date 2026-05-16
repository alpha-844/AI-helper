<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StandingsService;
use Exception;

class StandingsApiController extends Controller
{
    protected $standingsService;

    public function __construct(StandingsService $standingsService)
    {
        $this->standingsService = $standingsService;
    }

    public function getStandings(Request $request)
    {
        try {
            $leagueCode = strtoupper(trim($request->query('league', 'PL')));
            $seasonInput = trim($request->query('season', ''));
            $season = null;

            if ($seasonInput !== '') {
                if (!preg_match('/^\d{4}$/', $seasonInput)) {
                    return response()->json([
                        'ok' => false,
                        'message' => 'Invalid season value. Use year format, for example: 2025.'
                    ], 422);
                }
                $season = (int) $seasonInput;
            }

            $result = $this->standingsService->getStandings($leagueCode, $season);

            return response()->json(array_merge(['ok' => true], $result));

        } catch (Exception $e) {
            \Log::error('get_standings failed: ' . $e->getMessage());
            return response()->json([
                'ok' => false,
                'message' => 'Failed to load standings right now. Please try again later.'
            ], 500);
        }
    }
}
