<x-app-layout>
    <div class="container" style="margin-top: var(--sp-2xl); padding-bottom: var(--sp-2xl);">
        <h2 class="section-title">Profile</h2>

        <div style="display: flex; flex-direction: column; gap: var(--sp-lg); margin-top: var(--sp-lg); max-width: 600px;">
            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-xl);">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-xl);">
                @include('profile.partials.update-password-form')
            </div>

            <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-xl);">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
