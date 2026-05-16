<x-app-layout>
    <x-slot name="title">League Standings</x-slot>
<div class="container standings-page">
	<div class="standings-head">
		<h2 class="section-title">League Standings</h2>
		<p class="standings-subtitle">Choose a league and season to view the latest table.</p>
	</div>

	<div class="standings-controls">
		<label class="standings-control">
			<span>League</span>
			<select id="standingsLeague">
				<option value="PL">Premier League (PL)</option>
				<option value="PD">La Liga (PD)</option>
				<option value="SA">Serie A (SA)</option>
				<option value="FL1">Ligue 1 (FL1)</option>
				<option value="BL1">Bundesliga (BL1)</option>
			</select>
		</label>

		<label class="standings-control">
			<span>Season</span>
			<select id="standingsSeason"></select>
		</label>
	</div>

	<div class="standings-meta">
		<div class="standings-meta-main">
			<img id="standingsCompetitionEmblem" class="standings-emblem" alt="Competition emblem" hidden>
			<div>
				<h3 id="standingsCompetitionName">Loading...</h3>
				<p id="standingsCompetitionInfo"></p>
			</div>
		</div>
		<p id="standingsSeasonInfo" class="standings-season-info"></p>
	</div>

	<p id="standingsCacheInfo" class="standings-cache-info"></p>
	<p id="standingsMessage" class="standings-message">Loading standings...</p>

	<div class="standings-table-wrap">
		<table class="standings-table" id="standingsTable" hidden>
			<thead>
				<tr>
					<th>#</th>
					<th>Team</th>
					<th>P</th>
					<th>W</th>
					<th>D</th>
					<th>L</th>
					<th>GF</th>
					<th>GA</th>
					<th>GD</th>
					<th>Pts</th>
					<th>Form</th>
				</tr>
			</thead>
			<tbody id="standingsBody"></tbody>
		</table>
	</div>
</div>

@push('scripts')
<script src="{{ asset('assets/js/standings.js') }}"></script>
@endpush
</x-app-layout>
