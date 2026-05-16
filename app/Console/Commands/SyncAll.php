<?php

namespace App\Console\Commands;

use App\Enums\Leagues;
use Illuminate\Console\Command;

class SyncAll extends Command
{
    protected $signature = 'sync:all
                            {--leagues= : Comma-separated list of league codes (e.g. PL,PD,SA). Defaults to Big Five.}';

    protected $description = 'Sync leagues, teams, and fixtures for given leagues from football-data.org';

    public function handle()
    {
        $leagues = $this->option('leagues') ?: Leagues::allCodes();

        $this->info('=== Step 1: Syncing Leagues ===');
        $this->call('leagues:sync', ['--leagues' => $leagues]);

        // Rate limit: 10 requests per minute. Wait between steps.
        $this->info('Waiting 10 seconds before syncing teams (rate limit)...');
        sleep(10);

        $this->info('=== Step 2: Syncing Teams ===');
        $this->call('teams:sync', ['--leagues' => $leagues]);

        $this->info('Waiting 10 seconds before syncing fixtures (rate limit)...');
        sleep(10);

        $this->info('=== Step 3: Syncing Fixtures ===');
        $this->call('fixtures:sync', ['--leagues' => $leagues]);

        $this->info('All sync completed.');

        return Command::SUCCESS;
    }
}