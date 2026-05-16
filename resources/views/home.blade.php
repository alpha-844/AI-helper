<x-app-layout>
    <div style="flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center;">
        <div class="guide-hero" style="width: 100%;">
            <div class="container">
                <span class="badge" style="margin-bottom: var(--sp-md);">Your Ultimate Football Platform</span>
                <h1 style="font-weight: bold; font-size: clamp(88px, 12vw, 140px);">MATCH<span>MIND</span></h1>
                
                @auth
                    <p style="margin-top: var(--sp-lg);">Welcome back, <strong>{{ Auth::user()->username }}</strong>! Are you ready for the upcoming matchweek?</p>
                    <div style="margin-top: var(--sp-xl);">
                        <a href="{{ route('fixtures.index') }}" class="btn btn-primary" style="padding: 12px 24px; font-size: 16px;">Predict Upcoming Fixtures &rarr;</a>
                    </div>
                @else
                    <p style="margin-top: var(--sp-lg);">Join the ultimate sports match predictor. Guess the scores and climb the leaderboard.</p>
                    <div style="margin-top: var(--sp-xl); display: flex; gap: var(--sp-md); justify-content: center;">
                        <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 12px 24px; font-size: 16px;">Login to Predict</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary" style="padding: 12px 24px; font-size: 16px;">Create Account</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
