<?php

namespace App\Http\Controllers;

use App\Enums\FixtureStatus;
use App\Enums\PredictionResult;
use App\Models\Fixture;
use App\Models\Prediction;
use App\Http\Requests\StorePredictionRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PredictionApiController extends Controller
{
    // GET /api/predictions (list user's predictions)
    public function index()
    {
        $user = Auth::user();
        $predictions = $user->predictions()
            ->with(['fixture.homeTeam', 'fixture.awayTeam', 'fixture.league'])
            ->get();

        $now = now();
        foreach ($predictions as $prediction) {
            $fixture = $prediction->fixture;
            $kickoff = $fixture->kickoff_time;
            $status = FixtureStatus::tryFrom($fixture->status);

            // Whether the fixture is still upcoming (editable)
            $prediction->is_upcoming = $kickoff->gt($now) && ($status?->isEditable() ?? false);

            // Whether the prediction is locked (cannot be edited/deleted)
            $prediction->locked = now()->gte($kickoff) || !($status?->isEditable() ?? false);
        }

        return response()->json([
            'message' => 'Predictions retrieved.',
            'predictions' => $predictions,
        ]);
    }

    // GET /api/fixtures/{api_fixture_id} (for pre-filling form)
    public function getFixture(int $apiFixtureId)
    {
        $fixture = Fixture::with(['homeTeam', 'awayTeam', 'league'])
            ->where('api_fixture_id', $apiFixtureId)
            ->firstOrFail();

        $user = Auth::user();
        $prediction = Prediction::where('user_id', $user->id)
            ->where('fixture_id', $fixture->id)
            ->first();

        $kickoff = $fixture->kickoff_time;
        $status = FixtureStatus::tryFrom($fixture->status);
        $locked = now()->gte($kickoff) || !($status?->isEditable() ?? false);

        return response()->json([
            'fixture' => $fixture,
            'prediction' => $prediction,
            'locked' => $locked,
        ]);
    }

    // POST /api/predictions
    public function store(StorePredictionRequest $request)
    {
        $validated = $request->validated();
        $user = Auth::user();

        $fixture = Fixture::where('api_fixture_id', $validated['api_fixture_id'])->firstOrFail();

        // Lock check
        if (now()->gte($fixture->kickoff_time)) {
            return response()->json(['error' => 'Predictions are locked once the match kicks off.'], 403);
        }

        $status = FixtureStatus::tryFrom($fixture->status);
        if (!$status || !$status->isEditable()) {
            return response()->json(['error' => 'Predictions are locked for this match.'], 403);
        }

        $prediction = Prediction::updateOrCreate(
            [
                'user_id' => $user->id,
                'fixture_id' => $fixture->id,
            ],
            [
                'predicted_home' => $validated['predicted_home'],
                'predicted_away' => $validated['predicted_away'],
                'result' => PredictionResult::PENDING->value,
            ]
        );

        return response()->json([
            'message' => 'Prediction saved.',
            'prediction' => $prediction,
        ]);
    }

    // DELETE /api/predictions/{api_fixture_id}
    public function destroy(int $apiFixtureId)
    {
        $fixture = Fixture::where('api_fixture_id', $apiFixtureId)->firstOrFail();
        $user = Auth::user();

        // Lock check
        if (now()->gte($fixture->kickoff_time)) {
            return response()->json(['error' => 'Predictions are locked once the match kicks off.'], 403);
        }

        $status = FixtureStatus::tryFrom($fixture->status);
        if (!$status || !$status->isEditable()) {
            return response()->json(['error' => 'Predictions are locked for this match.'], 403);
        }

        $deleted = Prediction::where('user_id', $user->id)
            ->where('fixture_id', $fixture->id)
            ->delete();

        if ($deleted) {
            return response()->json(['message' => 'Prediction deleted.']);
        } else {
            return response()->json(['error' => 'Prediction not found.'], 404);
        }
    }

    public function recalculate(Request $request)
    {
        $user = Auth::user();
        $service = app(\App\Services\PredictionService::class);

        // Get all unfinished predictions for this user where fixture is finished
        $predictions = Prediction::where('user_id', $user->id)
            ->where('result', PredictionResult::PENDING->value)
            ->whereHas('fixture', function ($q) {
                $q->where('status', FixtureStatus::FINISHED->value)
                    ->whereNotNull('home_score')
                    ->whereNotNull('away_score');
            })
            ->with('fixture')
            ->get();

        $count = 0;
        foreach ($predictions as $prediction) {
            $service->updatePredictionScore($prediction);
            $count++;
        }

        // Recalculate user total points
        $service->updateUserTotalPoints($user);

        return response()->json([
            'message' => "Recalculated $count predictions.",
            'new_total' => $user->total_points,
        ]);
    }
}
