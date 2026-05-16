<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ValidationTest extends TestCase
{
    /**
     * The prediction validation rules (mirrored from StorePredictionRequest).
     */
    private function predictionRules(): array
    {
        return [
            'api_fixture_id' => 'required|integer',
            'predicted_home' => 'required|integer|min:0|max:99',
            'predicted_away' => 'required|integer|min:0|max:99',
        ];
    }

    /**
     * Test that valid prediction data passes validation.
     */
    public function test_valid_prediction_passes(): void
    {
        $validator = Validator::make([
            'api_fixture_id' => 12345,
            'predicted_home' => 2,
            'predicted_away' => 1,
        ], $this->predictionRules());

        $this->assertTrue($validator->passes());
    }

    /**
     * Test that predicted_home must be an integer.
     */
    public function test_predicted_home_must_be_integer(): void
    {
        $validator = Validator::make([
            'api_fixture_id' => 12345,
            'predicted_home' => 'abc',
            'predicted_away' => 1,
        ], $this->predictionRules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('predicted_home', $validator->errors()->toArray());
    }

    /**
     * Test that predicted_away must be an integer.
     */
    public function test_predicted_away_must_be_integer(): void
    {
        $validator = Validator::make([
            'api_fixture_id' => 12345,
            'predicted_home' => 1,
            'predicted_away' => 'xyz',
        ], $this->predictionRules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('predicted_away', $validator->errors()->toArray());
    }

    /**
     * Test that scores cannot be negative.
     */
    public function test_scores_cannot_be_negative(): void
    {
        $validator = Validator::make([
            'api_fixture_id' => 12345,
            'predicted_home' => -1,
            'predicted_away' => 0,
        ], $this->predictionRules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('predicted_home', $validator->errors()->toArray());
    }

    /**
     * Test that scores cannot exceed 99.
     */
    public function test_scores_cannot_exceed_max(): void
    {
        $validator = Validator::make([
            'api_fixture_id' => 12345,
            'predicted_home' => 100,
            'predicted_away' => 0,
        ], $this->predictionRules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('predicted_home', $validator->errors()->toArray());
    }

    /**
     * Test that api_fixture_id is required.
     */
    public function test_fixture_id_is_required(): void
    {
        $validator = Validator::make([
            'predicted_home' => 1,
            'predicted_away' => 0,
        ], $this->predictionRules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('api_fixture_id', $validator->errors()->toArray());
    }

    /**
     * Test that predicted_home is required.
     */
    public function test_predicted_home_is_required(): void
    {
        $validator = Validator::make([
            'api_fixture_id' => 12345,
            'predicted_away' => 0,
        ], $this->predictionRules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('predicted_home', $validator->errors()->toArray());
    }

    /**
     * Test that predicted_away is required.
     */
    public function test_predicted_away_is_required(): void
    {
        $validator = Validator::make([
            'api_fixture_id' => 12345,
            'predicted_home' => 1,
        ], $this->predictionRules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('predicted_away', $validator->errors()->toArray());
    }
}
