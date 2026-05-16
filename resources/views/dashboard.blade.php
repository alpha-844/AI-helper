<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
<div class="container" style="margin-top: var(--sp-2xl); padding-bottom: var(--sp-2xl);">

    {{-- Hero section --}}
    <section class="user-hero" style="padding: var(--sp-xl) 0; text-align: center;">
        <h1 style="font-family: var(--font-display); font-size: 48px; margin-bottom: var(--sp-sm);">
            Welcome back, {{ Auth::user()->username }}
        </h1>
        <p style="color: var(--text-secondary); font-size: 18px;">
            You're ranked <strong style="color: var(--green-bright);">#{{ $userRank }}</strong> on the leaderboard.
        </p>
    </section>

    {{-- User KPIs --}}
    <section class="user-kpis" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--sp-lg); margin-bottom: var(--sp-2xl);">
        <article class="kpi-card" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-lg);">
            <h2 style="color: var(--text-secondary); font-size: 14px; margin-bottom: var(--sp-sm);">My Predictions</h2>
            <strong style="font-family: var(--font-display); font-size: 36px; color: var(--text-white); display: block; margin-bottom: var(--sp-xs);">{{ $totalPredictions }}</strong>
            <p style="color: var(--green-bright); font-size: 14px;">+{{ $weekPredictions }} this week</p>
        </article>

        <article class="kpi-card" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-lg);">
            <h2 style="color: var(--text-secondary); font-size: 14px; margin-bottom: var(--sp-sm);">Exact Scores</h2>
            <strong style="font-family: var(--font-display); font-size: 36px; color: var(--green-bright); display: block; margin-bottom: var(--sp-xs);">{{ $exactScores }}</strong>
            <p style="color: var(--text-secondary); font-size: 14px;">{{ $exactRate }}% exact rate</p>
        </article>

        <article class="kpi-card" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-lg);">
            <h2 style="color: var(--text-secondary); font-size: 14px; margin-bottom: var(--sp-sm);">Total Points</h2>
            <strong style="font-family: var(--font-display); font-size: 36px; color: var(--text-white); display: block; margin-bottom: var(--sp-xs);">{{ $totalPoints }}</strong>
            <p style="color: var(--text-secondary); font-size: 14px;">All time</p>
        </article>

        <article class="kpi-card" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-lg);">
            <h2 style="color: var(--text-secondary); font-size: 14px; margin-bottom: var(--sp-sm);">Accuracy</h2>
            <strong style="font-family: var(--font-display); font-size: 36px; color: var(--green-bright); display: block; margin-bottom: var(--sp-xs);">{{ $accuracyPct }}%</strong>
            <p style="color: var(--text-secondary); font-size: 14px;">Correct outcomes</p>
        </article>
    </section>

    {{-- Upcoming Fixtures --}}
    <section class="user-fixtures" style="margin-bottom: var(--sp-2xl);">
        <h2 style="font-family: var(--font-display); font-size: 32px; margin-bottom: var(--sp-lg);">Upcoming Fixtures</h2>

        @if($fixtures->isEmpty())
            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-2xl); text-align: center;">
                <p style="color: var(--text-secondary);">No fixtures available at the moment.</p>
                <a href="{{ route('fixtures.index') }}" class="btn btn-primary" style="margin-top: var(--sp-md);">Browse Fixtures</a>
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: var(--sp-lg);">
                @foreach($fixtures as $fx)
                    @php
                        $isScheduled = in_array($fx->status, ['NS', 'TIMED', 'SCHEDULED']);
                        $isLive = in_array($fx->status, ['IN_PLAY', 'PAUSED', 'LIVE']);
                        $isFinished = $fx->status === 'FT';
                        $statusBadge = $isLive ? '<span class="badge badge-live">Live</span>' : ($isScheduled ? '<span class="badge badge-upcoming">Upcoming</span>' : ($isFinished ? '<span class="badge badge-fulltime">Full Time</span>' : '<span class="badge badge-postponed">' . e($fx->status) . '</span>'));
                    @endphp
                    <div class="match-card" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-lg);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--sp-md);">
                            {!! $statusBadge !!}
                            <span style="color: var(--text-secondary); font-size: 14px;">{{ $fx->league->name }} • MD {{ $fx->matchday ?? '-' }}</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--sp-md);">
                            <div style="flex: 1; text-align: center;">
                                @if($fx->homeTeam->logo_url)
                                    <img src="{{ $fx->homeTeam->logo_url }}" alt="{{ $fx->homeTeam->name }}" style="width: 48px; height: 48px; object-fit: contain; margin-bottom: var(--sp-xs);">
                                @endif
                                <p style="color: var(--text-primary); font-weight: 600; font-size: 14px;">{{ $fx->homeTeam->name }}</p>
                            </div>

                            <div style="text-align: center; padding: 0 var(--sp-md);">
                                @if($isFinished && $fx->home_score !== null)
                                    <div style="font-family: var(--font-display); font-size: 28px; color: var(--text-white);">
                                        {{ $fx->home_score }} - {{ $fx->away_score }}
                                    </div>
                                    <p style="color: var(--text-secondary); font-size: 12px; margin-top: 4px;">Final</p>
                                @else
                                    <div style="font-size: 20px; color: var(--text-secondary);">VS</div>
                                    <p style="color: var(--text-secondary); font-size: 12px; margin-top: 4px;">{{ $fx->kickoff_time->format('M d H:i') }}</p>
                                @endif
                            </div>

                            <div style="flex: 1; text-align: center;">
                                @if($fx->awayTeam->logo_url)
                                    <img src="{{ $fx->awayTeam->logo_url }}" alt="{{ $fx->awayTeam->name }}" style="width: 48px; height: 48px; object-fit: contain; margin-bottom: var(--sp-xs);">
                                @endif
                                <p style="color: var(--text-primary); font-weight: 600; font-size: 14px;">{{ $fx->awayTeam->name }}</p>
                            </div>
                        </div>

                        @php $userPrediction = $fx->predictions->where('user_id', Auth::id())->first(); @endphp
                        @if($userPrediction)
                            <div style="border-top: 1px solid var(--card-border); padding-top: var(--sp-md); margin-top: var(--sp-md);">
                                <p style="color: var(--text-secondary); font-size: 12px; margin-bottom: 4px;">Your Prediction</p>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-family: var(--font-display); font-size: 20px; color: var(--green-bright);">
                                        {{ $userPrediction->predicted_home }} - {{ $userPrediction->predicted_away }}
                                    </span>
                                    @if($userPrediction->points_earned > 0)
                                        <span class="badge badge-correct">+{{ $userPrediction->points_earned }} pts</span>
                                    @elseif($userPrediction->result === 'INCORRECT')
                                        <span class="badge badge-wrong">Missed</span>
                                    @else
                                        <span class="badge badge-postponed">Pending</span>
                                    @endif
                                </div>
                            </div>
                        @elseif($isScheduled)
                            <a href="{{ route('predictions.show', $fx->api_fixture_id) }}" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: var(--sp-md);">
                                Make Prediction
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>

            <div style="text-align: center; margin-top: var(--sp-lg);">
                <a href="{{ route('fixtures.index') }}" class="btn btn-secondary">View All Fixtures</a>
            </div>
        @endif
    </section>

    {{-- Top Predictors --}}
    <section class="user-top-predictors">
        <h2 style="font-family: var(--font-display); font-size: 32px; margin-bottom: var(--sp-lg);">Top Predictors</h2>

        @if($topPredictors->isEmpty())
            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-2xl); text-align: center;">
                <p style="color: var(--text-secondary);">No predictors yet. Be the first!</p>
            </div>
        @else
            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--bg-dark); border-bottom: 1px solid var(--card-border);">
                            <th style="padding: var(--sp-md); text-align: left; color: var(--text-secondary); font-weight: 600; font-size: 14px;">Rank</th>
                            <th style="padding: var(--sp-md); text-align: left; color: var(--text-secondary); font-weight: 600; font-size: 14px;">User</th>
                            <th style="padding: var(--sp-md); text-align: center; color: var(--text-secondary); font-weight: 600; font-size: 14px;">Points</th>
                            <th style="padding: var(--sp-md); text-align: center; color: var(--text-secondary); font-weight: 600; font-size: 14px;">Predictions</th>
                            <th style="padding: var(--sp-md); text-align: center; color: var(--text-secondary); font-weight: 600; font-size: 14px;">Accuracy</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topPredictors as $index => $predictor)
                            @php
                                $accuracy = $predictor->total_predictions > 0
                                    ? round(($predictor->correct_predictions / $predictor->total_predictions) * 100)
                                    : 0;
                            @endphp
                            <tr style="border-bottom: 1px solid var(--card-border); {{ $predictor->id === Auth::id() ? 'background: rgba(0, 255, 163, 0.1);' : '' }}">
                                <td style="padding: var(--sp-md); color: var(--text-white); font-weight: 600;">#{{ $index + 1 }}</td>
                                <td style="padding: var(--sp-md); color: var(--text-primary);">
                                    {{ $predictor->username }}
                                    @if($predictor->id === Auth::id())
                                        <span style="color: var(--green-bright); font-size: 12px; margin-left: 4px;">(You)</span>
                                    @endif
                                </td>
                                <td style="padding: var(--sp-md); text-align: center; color: var(--green-bright); font-weight: 600;">{{ $predictor->total_points }}</td>
                                <td style="padding: var(--sp-md); text-align: center; color: var(--text-white);">{{ $predictor->total_predictions }}</td>
                                <td style="padding: var(--sp-md); text-align: center; color: var(--text-white);">{{ $accuracy }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="text-align: center; margin-top: var(--sp-lg);">
                <a href="{{ route('leaderboard.index') }}" class="btn btn-secondary">View Full Leaderboard</a>
            </div>
        @endif
    </section>
</div>
</x-app-layout>
