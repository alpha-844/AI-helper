<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // --- Stats for logged-in user ---
        $totalPredictions = $user->predictions()->count();
        $totalPoints = $user->total_points ?? 0;
        $exactScores = $user->predictions()->where('result', 'EXACT_SCORE')->count();
        $correctOutcomes = $user->predictions()->where('result', 'CORRECT_RESULT')->count();

        // Week stats (last 7 days)
        $weekPredictions = $user->predictions()
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        // Accuracy rates
        $scoredPredictions = $user->predictions()
            ->whereNotIn('result', ['pending'])
            ->count();
        $accuracyPct = $scoredPredictions > 0
            ? round((($exactScores + $correctOutcomes) / $scoredPredictions) * 100)
            : 0;
        $exactRate = $totalPredictions > 0
            ? round(($exactScores / $totalPredictions) * 100)
            : 0;

        // User rank (by total_points)
        $userRank = User::where('total_points', '>', $user->total_points)->count() + 1;

        // Upcoming fixtures (scheduled/not finished) that the user hasn't predicted (or even if predicted, show anyway – we'll show prediction data)
        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'league', 'predictions'])
            ->whereIn('status', ['NS', 'TIMED', 'SCHEDULED'])
            ->orderBy('kickoff_time')
            ->limit(5)
            ->get();

        // Top predictors (5 users with most points)
        $topPredictors = User::withCount(['predictions as total_predictions'])
            ->withCount(['predictions as correct_predictions' => function ($q) {
                $q->where('result', 'CORRECT_RESULT');
            }])
            ->orderBy('total_points', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'userRank',
            'totalPredictions',
            'weekPredictions',
            'exactScores',
            'exactRate',
            'totalPoints',
            'accuracyPct',
            'fixtures',
            'topPredictors'
        ));
    }
}