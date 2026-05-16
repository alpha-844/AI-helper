<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Fixture;
use App\Models\Prediction;
use App\Services\PredictionService;
use Tests\TestCase;

class ScoringTest extends TestCase
{
    private PredictionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PredictionService();
    }

    /**
     * Helper — build a Prediction + Fixture pair without persisting to DB.
     */
    private function makePrediction(
        int $predHome,
        int $predAway,
        int $realHome,
        int $realAway,
        string $status = 'FT',
    ): Prediction {
        $fixture = new Fixture([
            'status'     => $status,
            'home_score' => $realHome,
            'away_score' => $realAway,
        ]);

        $prediction = new Prediction([
            'predicted_home' => $predHome,
            'predicted_away' => $predAway,
        ]);

        // Manually set the relation so calculatePoints() can access it
        $prediction->setRelation('fixture', $fixture);

        return $prediction;
    }

    /**
     * 3 Points — Exact score match.
     * Predicted: 2-1, Actual: 2-1.
     */
    public function test_exact_score_returns_three_points(): void
    {
        $prediction = $this->makePrediction(2, 1, 2, 1);
        $this->assertSame(3, $this->service->calculatePoints($prediction));
    }

    /**
     * 3 Points — Exact score match with a draw.
     * Predicted: 0-0, Actual: 0-0.
     */
    public function test_exact_draw_returns_three_points(): void
    {
        $prediction = $this->makePrediction(0, 0, 0, 0);
        $this->assertSame(3, $this->service->calculatePoints($prediction));
    }

    /**
     * 1 Point — Correct outcome (home win) but wrong score.
     * Predicted: 1-0, Actual: 2-1.
     */
    public function test_correct_outcome_wrong_score_returns_one_point(): void
    {
        $prediction = $this->makePrediction(1, 0, 2, 1);
        $this->assertSame(1, $this->service->calculatePoints($prediction));
    }

    /**
     * 1 Point — Correct outcome (draw) but wrong score.
     * Predicted: 1-1, Actual: 2-2.
     */
    public function test_correct_draw_wrong_score_returns_one_point(): void
    {
        $prediction = $this->makePrediction(1, 1, 2, 2);
        $this->assertSame(1, $this->service->calculatePoints($prediction));
    }

    /**
     * 1 Point — Correct outcome (away win) but wrong score.
     * Predicted: 0-1, Actual: 1-3.
     */
    public function test_correct_away_win_wrong_score_returns_one_point(): void
    {
        $prediction = $this->makePrediction(0, 1, 1, 3);
        $this->assertSame(1, $this->service->calculatePoints($prediction));
    }

    /**
     * 0 Points — Incorrect outcome.
     * Predicted: 2-0 (home win), Actual: 0-1 (away win).
     */
    public function test_incorrect_outcome_returns_zero_points(): void
    {
        $prediction = $this->makePrediction(2, 0, 0, 1);
        $this->assertSame(0, $this->service->calculatePoints($prediction));
    }

    /**
     * 0 Points — Predicted draw, actual home win.
     * Predicted: 1-1 (draw), Actual: 2-1 (home win).
     */
    public function test_predicted_draw_actual_win_returns_zero_points(): void
    {
        $prediction = $this->makePrediction(1, 1, 2, 1);
        $this->assertSame(0, $this->service->calculatePoints($prediction));
    }

    /**
     * Null — Fixture not finished (status is NS).
     */
    public function test_unfinished_fixture_returns_null(): void
    {
        $prediction = $this->makePrediction(1, 0, 0, 0, 'NS');
        $this->assertNull($this->service->calculatePoints($prediction));
    }

    /**
     * Null — Fixture finished but scores are null.
     */
    public function test_finished_but_null_scores_returns_null(): void
    {
        $fixture = new Fixture([
            'status'     => 'FT',
            'home_score' => null,
            'away_score' => null,
        ]);

        $prediction = new Prediction([
            'predicted_home' => 1,
            'predicted_away' => 0,
        ]);
        $prediction->setRelation('fixture', $fixture);

        $this->assertNull($this->service->calculatePoints($prediction));
    }
}
