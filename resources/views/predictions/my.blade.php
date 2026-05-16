<x-app-layout>
<div class="container" style="margin-top: var(--sp-2xl);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--sp-xl); flex-wrap: wrap; gap: var(--sp-md);">
        <div>
            <h2 class="section-title">My Predictions</h2>
            <p style="color: var(--text-secondary); margin-top: 4px;">Every match you've predicted — upcoming and played.</p>
        </div>

        <div style="display:flex; gap: var(--sp-sm);">
            <button id="recalcBtn" class="btn btn-accent" style="gap: 8px; white-space: nowrap;">
                Recalculate my scores
            </button>
            <select id="my-predictions-filter" class="form-input" style="padding: var(--sp-sm) var(--sp-md); border-radius: var(--r-md); background: var(--card-bg); color: var(--text-primary); border: 1px solid var(--card-border);">
                <option value="ALL" selected>All Predictions</option>
                <option value="UPCOMING">Upcoming</option>
                <option value="PLAYED">Played</option>
            </select>
        </div>
    </div>

    @if($predictions->isEmpty())
        <div id="my-predictions-empty" style="text-align:center; background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-2xl) var(--sp-lg);">
            <div class="badge badge-upcoming" style="margin-bottom: var(--sp-md);">No predictions</div>
            <p style="color: var(--text-secondary); margin-bottom: var(--sp-lg);">You haven't made any predictions yet. Pick a match to get started.</p>
            <a href="{{ route('fixtures.index') }}" class="btn btn-primary">Browse Fixtures</a>
        </div>
    @else
        <div id="my-predictions-container" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: var(--sp-md);">
            @foreach($predictions as $prediction)
                @include('predictions.partials._card', ['prediction' => $prediction])
            @endforeach
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterEl = document.getElementById('my-predictions-filter');
        const cards = document.querySelectorAll('.prediction-card');
        
        // Instant Client-Side Filtering
        if (filterEl) {
            filterEl.addEventListener('change', function() {
                const filter = this.value;
                cards.forEach(card => {
                    const isUpcoming = card.dataset.upcoming === 'true';
                    if (filter === 'ALL') card.style.display = 'block';
                    else if (filter === 'UPCOMING') card.style.display = isUpcoming ? 'block' : 'none';
                    else if (filter === 'PLAYED') card.style.display = !isUpcoming ? 'block' : 'none';
                });
            });
        }

        // Recalculate Logic
        const recalcBtn = document.getElementById('recalcBtn');
        if (recalcBtn) {
            recalcBtn.addEventListener('click', async () => {
                recalcBtn.disabled = true;
                const originalText = recalcBtn.innerHTML;
                recalcBtn.innerHTML = '⏳ Recalculating...';
                
                try {
                    const response = await fetch('/api/predictions/recalc', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        window.location.reload();
                    } else {
                        alert(data.error || 'Recalculation failed.');
                    }
                } catch (err) {
                    alert('Network error. Could not recalc scores.');
                } finally {
                    recalcBtn.disabled = false;
                    recalcBtn.innerHTML = originalText;
                }
            });
        }

        // Delete Logic
        document.querySelectorAll('.delete-prediction-btn').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                const fixtureId = btn.getAttribute('data-delete-id');
                if (!fixtureId || !confirm('Delete this prediction?')) return;

                btn.disabled = true;
                btn.textContent = '...';

                try {
                    const response = await fetch(`/api/predictions/${fixtureId}`, {
                        method: 'DELETE',
                        headers: { 
                            'Accept': 'application/json', 
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                        }
                    });
                    
                    if (response.ok) {
                        window.location.reload();
                    } else {
                        const data = await response.json();
                        alert(data.error || 'Failed to delete.');
                        btn.disabled = false;
                        btn.textContent = 'Delete';
                    }
                } catch (err) {
                    alert('Network error.');
                    btn.disabled = false;
                    btn.textContent = 'Delete';
                }
            });
        });
    });
</script>
@endpush
</x-app-layout>