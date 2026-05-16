<x-app-layout>
    <style>
        
        .grid-2-col {
            display: grid;
            gap: var(--sp-md);
            grid-template-columns: repeat(2, 1fr);
            justify-content: center;
        }
        
        @media (max-width: 768px) {
            .grid-2-col {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <div class="container" style="margin-top: var(--sp-2xl);">
        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--sp-xl); flex-wrap: wrap; gap: var(--sp-md);">
            <div style="display: flex; align-items: center; gap: var(--sp-md);">
                <img id="league-logo" src="" alt="League Logo"
                    style="width: 120px; height: 120px; object-fit: contain; display: none;">
                <h2 class="section-title" id="league-title">Football Fixtures</h2>
            </div>

            <div style="display: flex; gap: var(--sp-sm);">
                <select id="league-filter" class="form-input custom-select"
                    style="padding: var(--sp-sm) var(--sp-md); border-radius: var(--r-md); background: var(--card-bg); color: var(--text-primary); border: 1px solid var(--card-border);">
                    @foreach ($leagues as $league)
                        <option value="{{ $league->api_league_id }}" {{ $loop->first ? 'selected' : '' }}>
                            {{ $league->name }}
                        </option>
                    @endforeach
                </select>
                <select id="status-filter" class="form-input custom-select"
                    style="padding: var(--sp-sm) var(--sp-md); border-radius: var(--r-md); background: var(--card-bg); color: var(--text-primary); border: 1px solid var(--card-border);">
                    <option value="ALL">All Matches</option>
                    <option value="TIMED" selected>Scheduled</option>
                    <option value="FINISHED">Finished</option>
                    <option value="IN_PLAY">Live</option>
                </select>
            </div>
        </div>

        <div id="fixtures-container" class="grid-2-col">
            <div id="loading-state"
                style="grid-column: 1 / -1; text-align: center; padding: var(--sp-2xl); background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg);">
                <div class="badge badge-upcoming" style="margin-bottom: var(--sp-md);">Loading...</div>
                <p style="color: var(--text-secondary);">Fetching the latest fixtures…</p>
            </div>
        </div>

        <div id="pagination-controls"
            style="display: flex; justify-content: center; gap: var(--sp-md); margin-top: var(--sp-xl);"></div>
    </div>

    @push('scripts')
        <script src="{{ asset('assets/js/fixtures.js') }}" defer></script>
    @endpush
</x-app-layout>
