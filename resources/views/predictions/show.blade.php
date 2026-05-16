<x-app-layout>
<div class="container" style="margin-top: var(--sp-2xl);">
    <div style="margin-bottom: var(--sp-lg);">
        <a href="{{ route('fixtures.index') }}" style="color: var(--text-secondary); text-decoration: none; font-size: 14px;">&larr; Back to Fixtures</a>
    </div>

    <div style="display:flex; flex-direction:column; gap: var(--sp-md); margin-bottom: var(--sp-lg); text-align:center;">
        <h2 class="section-title" style="margin:0;">Make Your Prediction</h2>
        <p style="color: var(--text-secondary); margin:0;">
            {{ $fixture->league->name }}
            @if($fixture->matchday)
                &bull; Matchday {{ $fixture->matchday }}
            @endif
        </p>
    </div>

    <div id="alert-message" class="alert" style="display:none; margin-bottom: var(--sp-md);"></div>

    <form id="predictionForm" class="match-card" style="padding: var(--sp-xl); max-width: 720px; margin: 0 auto;">
        @csrf
        <input type="hidden" name="api_fixture_id" value="{{ $fixture->api_fixture_id }}">

        <div class="match-card-top" style="justify-content:center; gap: var(--sp-md);">
            @if($locked)
                <span class="badge badge-wrong">Locked</span>
            @else
                <span class="badge badge-upcoming">Upcoming</span>
            @endif
            <span class="match-meta">{{ $fixture->kickoff_time->format('D, M j Y • H:i') }} UTC</span>
        </div>

        <div class="match-teams" style="justify-content:center; gap: var(--sp-lg); margin-top: var(--sp-lg);">
            <div class="team" style="flex:1; text-align:center;">
                <div class="team-crest" style="margin: 0 auto; width: 110px; height: 110px;">
                    <img src="{{ $fixture->homeTeam->logo_url }}" alt="{{ $fixture->homeTeam->name }}" style="width:100%; height:100%; object-fit: contain;">
                </div>
                <div class="team-name" style="margin-top: var(--sp-sm); font-size: 16px;">{{ $fixture->homeTeam->name }}</div>
                <input type="number" name="predicted_home" min="0" max="99" step="1" required
                    @if($locked) disabled @endif
                    value="{{ old('predicted_home', $existingPrediction->predicted_home ?? '') }}"
                    placeholder="0"
                    class="form-input"
                    style="margin-top: var(--sp-md); width: 90px; font-family: var(--font-display); font-size: 40px; text-align:center; padding: 8px; background: var(--deep-slate); color: var(--text-white); border: 1px solid var(--card-border); border-radius: var(--r-md);">
            </div>

            <div class="score-vs" style="font-size: 40px; align-self: center; color: var(--text-secondary);">VS</div>

            <div class="team" style="flex:1; text-align:center;">
                <div class="team-crest" style="margin: 0 auto; width: 110px; height: 110px;">
                    <img src="{{ $fixture->awayTeam->logo_url }}" alt="{{ $fixture->awayTeam->name }}" style="width:100%; height:100%; object-fit: contain;">
                </div>
                <div class="team-name" style="margin-top: var(--sp-sm); font-size: 16px;">{{ $fixture->awayTeam->name }}</div>
                <input type="number" name="predicted_away" min="0" max="99" step="1" required
                    @if($locked) disabled @endif
                    value="{{ old('predicted_away', $existingPrediction->predicted_away ?? '') }}"
                    placeholder="0"
                    class="form-input"
                    style="margin-top: var(--sp-md); width: 90px; font-family: var(--font-display); font-size: 40px; text-align:center; padding: 8px; background: var(--deep-slate); color: var(--text-white); border: 1px solid var(--card-border); border-radius: var(--r-md);">
            </div>
        </div>

        <div id="validation-errors" style="color: #e74c3c; margin-top: var(--sp-md); text-align:center;"></div>

        <div style="margin-top: var(--sp-lg); text-align:center;">
            @if($locked)
                <button type="button" class="btn" style="background: var(--card-border); color: var(--text-secondary); cursor: not-allowed;" disabled>Predictions Locked</button>
                @if($existingPrediction)
                    <p style="margin-top: var(--sp-sm); color: var(--text-secondary); font-size: 13px;">
                        You predicted <strong>{{ $existingPrediction->predicted_home }} – {{ $existingPrediction->predicted_away }}</strong>
                        on {{ $existingPrediction->updated_at->format('M j Y, H:i') }}.
                    </p>
                @endif
            @else
                <button type="submit" class="btn btn-primary" style="min-width: 200px; justify-content:center;">
                    {{ $existingPrediction ? 'Update Prediction' : 'Submit Prediction' }}
                </button>
                <p id="status-message" style="margin-top: var(--sp-sm); color: var(--text-secondary); font-size: 13px;">
                    @if($existingPrediction)
                        Last updated {{ $existingPrediction->updated_at->format('M j Y, H:i') }}. You can edit anytime until kickoff.
                    @else
                        You can edit your prediction anytime until kickoff.
                    @endif
                </p>
            @endif
        </div>
    </form>
</div>

<script>
    const form = document.getElementById('predictionForm');
    const alertDiv = document.getElementById('alert-message');
    const errorsDiv = document.getElementById('validation-errors');
    const statusMsg = document.getElementById('status-message');

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Clear previous messages
            alertDiv.style.display = 'none';
            errorsDiv.innerHTML = '';

            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('{{ route("predictions.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    // Success
                    alertDiv.className = 'alert alert-success';
                    alertDiv.textContent = result.message;
                    alertDiv.style.display = 'block';

                    // Update status message
                    if (statusMsg) {
                        const now = new Date();
                        statusMsg.innerHTML = `Last updated ${now.toLocaleString()}. You can edit anytime until kickoff.`;
                    }

                    // Optionally, update the submit button text
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn && submitBtn.textContent.includes('Submit Prediction')) {
                        submitBtn.textContent = 'Update Prediction';
                    }
                } else {
                    // Handle error response
                    if (result.errors) {
                        // Validation errors
                        const errorsHtml = Object.values(result.errors).flat().join('<br>');
                        errorsDiv.innerHTML = errorsHtml;
                    } else if (result.error) {
                        errorsDiv.innerHTML = result.error;
                    } else {
                        errorsDiv.innerHTML = 'Something went wrong. Please try again.';
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                errorsDiv.innerHTML = 'Network error. Please check your connection.';
            }

            // Scroll to messages
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
</script>

<style>
    .alert {
        padding: 12px 20px;
        border-radius: var(--r-md);
        background: #2ecc71;
        color: white;
    }
    .alert-danger {
        background: #e74c3c;
    }
</style>
</x-app-layout>