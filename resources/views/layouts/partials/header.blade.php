@php
    $user = Auth::user();
    $isLoggedIn = $user !== null;
    // $isAdmin = $isLoggedIn && $user->role === 'admin';
    // $isAdmin = $isLoggedIn && $user->role === \App\Enums\UserRole::ADMIN;
    $isAdmin = $isLoggedIn && $user->role->value === 'admin';
@endphp

<header>
    <nav class="nav-example">
        <a href="{{ url('/') }}" class="nav-logo">
            {{ substr(config('app.name'), 0, ceil(strlen(config('app.name'))/2)) }}<span>{{ substr(config('app.name'), ceil(strlen(config('app.name'))/2)) }}</span>
        </a>

        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ route('fixtures.index') }}">Fixtures</a></li>
            <li><a href="{{ route('standings.index') }}">Standings</a></li>
            <li><a href="{{ route('leaderboard.index') }}">Leaderboard</a></li>
        </ul>

        <div class="auth-section">
            @if ($isLoggedIn)
                <a href="{{ route('predictions.my') }}" class="btn btn-primary" style="white-space: nowrap; padding: 10px; margin-left: 15px">My
                    Predictions</a>
                <a href="{{ route('profile.show') }}"
                    class="btn btn-secondary"
                    style="color: var(--text-primary); text-decoration: none; font-weight: 500;">
                    {{ $user->username }}
                </a>
                @if ($isAdmin)
                    <a href="{{ route('admin.dashboard') }}"
                        style="color: var(--text-primary); text-decoration: none; font-weight: 500; padding: 10px;">Panel</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">Login</a>
                <a href="{{ route('register') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px;">Register</a>
            @endif
        </div>
    </nav>
</header>
