<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Fixture;
use App\Models\League;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PredictionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a logged-in user can submit a prediction via the API endpoint.
     */
    public function test_authenticated_user_can_submit_prediction(): void
    {
        // Arrange — create user and fixture chain
        $user = User::factory()->create(['role' => 'user']);

        $league = League::factory()->create();
        $homeTeam = Team::factory()->create(['league_id' => $league->id]);
        $awayTeam = Team::factory()->create(['league_id' => $league->id]);

        $fixture = Fixture::factory()->create([
            'league_id'    => $league->id,
            'home_team_id' => $homeTeam->id,
            'away_team_id' => $awayTeam->id,
            'status'       => 'NS',
            'kickoff_time' => now()->addDays(3),
            'home_score'   => null,
            'away_score'   => null,
        ]);

        // Act — POST to the predictions API as the authenticated user
        $response = $this->actingAs($user)->postJson('/api/predictions', [
            'api_fixture_id' => $fixture->api_fixture_id,
            'predicted_home' => 2,
            'predicted_away' => 1,
        ]);

        // Assert — response is successful and DB has the prediction
        $response->assertStatus(200)
                 ->assertJsonFragment(['message' => 'Prediction saved.']);

        $this->assertDatabaseHas('predictions', [
            'user_id'        => $user->id,
            'fixture_id'     => $fixture->id,
            'predicted_home' => 2,
            'predicted_away' => 1,
        ]);
    }

    /**
     * Test that an unauthenticated user cannot submit a prediction.
     */
    public function test_unauthenticated_user_cannot_submit_prediction(): void
    {
        $fixture = Fixture::factory()->create([
            'status'       => 'NS',
            'kickoff_time' => now()->addDays(3),
        ]);

        $response = $this->postJson('/api/predictions', [
            'api_fixture_id' => $fixture->api_fixture_id,
            'predicted_home' => 1,
            'predicted_away' => 0,
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test that a prediction cannot be submitted for a locked fixture.
     */
    public function test_cannot_predict_locked_fixture(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $fixture = Fixture::factory()->create([
            'status'       => 'NS',
            'kickoff_time' => now()->subHour(), // already kicked off
        ]);

        $response = $this->actingAs($user)->postJson('/api/predictions', [
            'api_fixture_id' => $fixture->api_fixture_id,
            'predicted_home' => 1,
            'predicted_away' => 0,
        ]);

        $response->assertStatus(403)
                 ->assertJsonFragment(['error' => 'Predictions are locked once the match kicks off.']);
    }
}
