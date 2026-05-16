<?php

namespace App\Http\Controllers;

use App\Enums\FixtureStatus;
use App\Models\Fixture;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PredictionController extends Controller
{
    // Show prediction form for a specific fixture (by api_fixture_id)
    public function show(int $apiFixtureId)
    {
        $fixture = Fixture::with(['homeTeam', 'awayTeam', 'league'])
            ->where('api_fixture_id', $apiFixtureId)
            ->firstOrFail();

        $user = Auth::user();

        $existingPrediction = Prediction::where('user_id', $user->id)
            ->where('fixture_id', $fixture->id)
            ->first();

        $kickoff = $fixture->kickoff_time;
        $status = FixtureStatus::tryFrom($fixture->status);
        $locked = now()->gte($kickoff) || !($status?->isEditable() ?? false);

        return view('predictions.show', compact('fixture', 'existingPrediction', 'locked'));
    }

    // List all predictions of the logged-in user
    public function myPredictions()
    {
        $user = Auth::user();
        $predictions = $user->predictions()
            ->with(['fixture.homeTeam', 'fixture.awayTeam', 'fixture.league'])
            ->orderByDesc('created_at')
            ->get();

        // Calculate "is_upcoming" for each prediction
        $now = now();
        foreach ($predictions as $prediction) {
            $fixture = $prediction->fixture;
            $kickoff = $fixture->kickoff_time;
            $status = FixtureStatus::tryFrom($fixture->status);
            $prediction->is_upcoming = $kickoff->gt($now) && ($status?->isEditable() ?? false);
        }

        return view('predictions.my', compact('predictions'));
    }
}