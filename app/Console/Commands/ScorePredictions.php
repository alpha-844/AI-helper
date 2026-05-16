<?php

namespace App\Console\Commands;

use App\Enums\FixtureStatus;
use App\Enums\PredictionResult;
use App\Models\Fixture;
use App\Services\PredictionService;
use Illuminate\Console\Command;

class ScorePredictions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'predictions:score';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Score all pending predictions for finished fixtures';

    /**
     * Execute the console command.
     */
    public function handle(PredictionService $service)
    {
        $fixtures = Fixture::where('status', FixtureStatus::FINISHED->value)
            ->whereNotNull('home_score')
            ->whereNotNull('away_score')
            ->whereHas('predictions', function ($q) {
                $q->where('result', PredictionResult::PENDING->value);
            })
            ->get();

        if ($fixtures->isEmpty()) {
            $this->info('No finished fixtures with pending predictions found.');
            return Command::SUCCESS;
        }

        $this->info("Found {$fixtures->count()} finished fixtures with pending predictions.");

        foreach ($fixtures as $fixture) {
            $service->refreshScoresForFixture($fixture);
            $this->line("Scored predictions for fixture #{$fixture->id} ({$fixture->api_fixture_id})");
        }

        $this->info('Scoring completed.');

        return Command::SUCCESS;
    }
}