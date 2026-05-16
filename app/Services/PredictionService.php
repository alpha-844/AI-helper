<?php

namespace App\Services;

use App\Enums\FixtureStatus;
use App\Enums\PredictionResult;
use App\Models\Prediction;
use App\Models\Fixture;
use App\Models\User;

class PredictionService
{
    public function isEditable(Fixture $fixture): bool
    {
        $status = FixtureStatus::tryFrom($fixture->status);
        return now()->lt($fixture->kickoff_time) && ($status?->isEditable() ?? false);
    }

    public function calculatePoints(Prediction $prediction): ?int
    {
        $fixture = $prediction->fixture;
        $status = FixtureStatus::tryFrom($fixture->status);

        if (!$status?->isFinished() || $fixture->home_score === null || $fixture->away_score === null) {
            return null;
        }

        $predHome = $prediction->predicted_home;
        $predAway = $prediction->predicted_away;
        $realHome = $fixture->home_score;
        $realAway = $fixture->away_score;

        if ($predHome == $realHome && $predAway == $realAway) {
            return 3;
        }

        $predResult = $predHome <=> $predAway;
        $realResult = $realHome <=> $realAway;
        if ($predResult == $realResult) {
            return 1;
        }

        return 0;
    }

    public function updatePredictionScore(Prediction $prediction): void
    {
        $points = $this->calculatePoints($prediction);
        if ($points !== null) {
            $result = match($points) {
                3 => PredictionResult::EXACT_SCORE->value,
                1 => PredictionResult::CORRECT_RESULT->value,
                default => PredictionResult::INCORRECT->value,
            };
            $prediction->update([
                'points_earned' => $points,
                'result' => $result,
            ]);
        }
    }

    public function updateUserTotalPoints(User $user): void
    {
        $total = $user->predictions()->sum('points_earned');
        $user->update(['total_points' => $total]);
    }

    public function refreshScoresForFixture(Fixture $fixture): void
    {
        $predictions = $fixture->predictions;
        foreach ($predictions as $prediction) {
            $this->updatePredictionScore($prediction);
        }
        // Update each user's total points
        $users = $predictions->pluck('user')->unique();
        foreach ($users as $user) {
            $this->updateUserTotalPoints($user);
        }
    }
}