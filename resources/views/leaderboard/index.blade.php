<x-app-layout>
<div class="container">
    <h2 class="section-title">Leaderboard</h2>

    <!-- Top 3 Podium -->
    <div id="podium" class="component-grid">
        @if(isset($error))
            <div class="error-message">{{ $error }}</div>
        @else
            @php
                $top3 = array_slice($leaderboard, 0, 3);
                $positions = ['🥇', '🥈', '🥉'];
            @endphp
            
            @foreach($top3 as $index => $user)
                <div class="podium-item {{ $index === 0 ? 'first' : '' }}">
                    <div class="podium-medal">{{ $positions[$index] }}</div>
                    
                    <div class="podium-avatar">
                        @if($user->profile_pic_path)
                            <img src="{{ $user->profile_pic_path }}" alt="{{ $user->username }}">
                        @else
                            <span class="default-avatar">👤</span>
                        @endif
                    </div>

                    <div class="podium-username">{{ $user->username }}</div>
                    
                    <div class="podium-points">
                        {{ $user->total_points }}
                        <span class="points-label">points</span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Full Leaderboard Table -->
    <div>
        <table class="standings-table" id="leaderboard-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Player</th>
                    <th>Predictions</th>
                    <th>Correct Scores</th>
                    <th>Partially Correct Scores</th>
                    <th>Accuracy</th>
                    <th>Total Points</th>
                </tr>
            </thead>
            <tbody id="leaderboard-body">
                @if(isset($error))
                    <tr>
                        <td colspan="7" class="error-message">{{ $error }}</td>
                    </tr>
                @else
                    @foreach($leaderboard as $index => $user)
                        @php
                            $rank = $index + 1;
                        @endphp
                        <tr class="{{ $rank <= 3 ? 'highlighted' : '' }}">
                            <td>
                                <span class="rank-num {{ $rank === 1 ? 'top' : '' }}">{{ $rank }}</span>
                            </td>
                            <td>
                                <div class="user-info">
                                    <div class="table-avatar">
                                        @if($user->profile_pic_path)
                                            <img src="{{ $user->profile_pic_path }}" alt="{{ $user->username }}">
                                        @else
                                            <span class="default-avatar">👤</span>
                                        @endif
                                    </div>
                                    <span class="username">{{ $user->username }}</span>
                                </div>
                            </td>
                            <td class="text-center">{{ $user->total_predictions }}</td>
                            <td class="text-center">{{ $user->exact_scores }}</td>
                            <td class="text-center">{{ $user->correct_results }}</td>
                            <td class="text-center">
                                <span class="accuracy {{ ($user->accuracy ?? 0) >= 70 ? 'high' : 'normal' }}">
                                    {{ $user->accuracy ?? 0 }}%
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="points-cell">{{ $user->total_points }}</span>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>