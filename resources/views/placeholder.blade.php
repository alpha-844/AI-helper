<x-app-layout>
    <div class="container" style="margin-top: var(--sp-2xl);">
        <h2 class="section-title">Coming Soon</h2>

        <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-2xl); text-align: center; margin-top: var(--sp-lg);">
            <div style="font-size: 64px; margin-bottom: var(--sp-md);">🏗️</div>
            <h3 style="font-family: var(--font-display); font-size: 28px; color: var(--text-white); margin-bottom: var(--sp-sm);">
                {{ __('Page Under Construction') }}
            </h3>
            <p style="color: var(--text-secondary); margin-bottom: var(--sp-xl);">
                {{ __('This feature is coming soon. Check back later!') }}
            </p>
            <div style="display: flex; justify-content: center; gap: var(--sp-md);">
                <a href="{{ url('/') }}" class="btn btn-secondary">
                    {{ __('Back to Home') }}
                </a>
                @auth
                    <a href="{{ route('predictions.my') }}" class="btn btn-primary">
                        {{ __('My Predictions') }}
                    </a>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
