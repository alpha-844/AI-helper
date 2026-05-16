@php
    $fixture = $prediction->fixture;
    $isUpcoming = $prediction->is_upcoming ?? false;
    $kickoffTime = $fixture->kickoff_time;
    $status = $fixture->status;
    $locked = now()->gte($kickoffTime) || !in_array($status, ['SCHEDULED', 'TIMED', 'POSTPONED']);
    
    // Format the badge for played matches
    $badgeText = '';
    $resultBadge = 'badge-postponed';
    if (!$isUpcoming) {
        if ($prediction->result === 'EXACT_SCORE') {
            $resultBadge = 'badge-correct';
            $badgeText = '✓ Exact (+'.$prediction->points_earned.' pts)';
        } elseif ($prediction->result === 'CORRECT_RESULT') {
            $resultBadge = 'badge-correct';
            $badgeText = '✓ Correct (+'.$prediction->points_earned.' pts)';
        } elseif ($prediction->result === 'INCORRECT') {
            $resultBadge = 'badge-wrong';
            $badgeText = '✗ Wrong (0 pts)';
        } else {
            $resultBadge = 'badge-postponed';
            $badgeText = 'Pending';
        }
    }
@endphp

<div class="prediction-card match-card" data-fixture-id="{{ $fixture->api_fixture_id }}" data-status="{{ $status }}" data-kickoff="{{ $kickoffTime->timestamp }}" data-upcoming="{{ $isUpcoming ? 'true' : 'false' }}">
    <div class="match-card-top">
        @if($isUpcoming)
            @if($locked)
                <span class="badge" style="background:rgba(58,65,76,.4);color:var(--text-secondary);border:1px solid var(--card-border)">Locked</span>
            @else
                <span class="badge badge-upcoming">Upcoming</span>
            @endif
            <span class="match-meta">{{ $kickoffTime->format('D, M j Y • H:i') }}</span>
        @else
            <span class="badge {{ $resultBadge }}">{{ $badgeText }}</span>
            <span class="match-meta">{{ $status === 'FINISHED' ? 'Full Time' : $status }}</span>
        @endif
    </div>

    <div class="match-teams" style="justify-content:center; gap: var(--sp-lg);">
        <div class="team" style="flex:1;">
            <div class="team-crest" style="width:50px; height:50px; background:transparent;">
                <img src="{{ $fixture->homeTeam->logo_url }}" alt="{{ $fixture->homeTeam->name }}" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <div class="team-name" style="text-align:center;">{{ $fixture->homeTeam->name }}</div>
        </div>

        <div style="text-align:center;">
            @if(!$isUpcoming && $fixture->home_score !== null && $fixture->away_score !== null)
                {{-- Finished Match --}}
                <div style="font-family:var(--font-display);font-size:40px;color:var(--text-white);letter-spacing:.06em;line-height:1">{{ $fixture->home_score }} – {{ $fixture->away_score }}</div>
                <div style="font-family:var(--font-mono);font-size:10px;color:var(--text-tertiary);margin-top:2px">Your pick: {{ $prediction->predicted_home }}–{{ $prediction->predicted_away }}</div>
            @else
                {{-- Upcoming Match --}}
                <div style="font-family:var(--font-display);font-size:32px;color:var(--green-bright);letter-spacing:.06em;line-height:1">{{ $prediction->predicted_home }} – {{ $prediction->predicted_away }}</div>
                <div style="font-family:var(--font-mono);font-size:10px;color:var(--text-tertiary);margin-top:2px">Your Pick</div>
            @endif
        </div>

        <div class="team" style="flex:1;">
            <div class="team-crest" style="width:50px; height:50px; background:transparent;">
                <img src="{{ $fixture->awayTeam->logo_url }}" alt="{{ $fixture->awayTeam->name }}" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <div class="team-name" style="text-align:center;">{{ $fixture->awayTeam->name }}</div>
        </div>
    </div>

    @if(!$locked && $isUpcoming)
        <div style="margin-top:var(--sp-md); display:flex; gap: 8px;">
            <a href="{{ route('predictions.show', $fixture->api_fixture_id) }}" class="btn btn-primary" style="flex:1; justify-content:center;">Edit</a>
            <button type="button" data-delete-id="{{ $fixture->api_fixture_id }}" class="btn delete-prediction-btn">Delete</button>
        </div>
    @endif
</div>