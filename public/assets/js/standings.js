(function () {
    'use strict';

    const LEAGUES = [
        { code: 'PL', label: 'Premier League' },
        { code: 'PD', label: 'La Liga' },
        { code: 'SA', label: 'Serie A' },
        { code: 'FL1', label: 'Ligue 1' },
        { code: 'BL1', label: 'Bundesliga' },
    ];

    document.addEventListener('DOMContentLoaded', initStandingsPage);

    function initStandingsPage() {
        const leagueSelect = document.getElementById('standingsLeague');
        const seasonSelect = document.getElementById('standingsSeason');
        if (!leagueSelect || !seasonSelect) return;

        const currentSeason = getCurrentSeasonStartYear();
        populateSeasonDropdown(seasonSelect, currentSeason);

        leagueSelect.addEventListener('change', loadStandings);
        seasonSelect.addEventListener('change', loadStandings);

        loadStandings();
    }

    function getCurrentSeasonStartYear() {
        const now = new Date();
        const year = now.getFullYear();
        const month = now.getMonth() + 1;
        return month >= 7 ? year : year - 1;
    }

    function populateSeasonDropdown(select, currentSeason) {
        select.innerHTML = '';

        for (let season = currentSeason; season >= currentSeason - 2; season -= 1) {
            const option = document.createElement('option');
            option.value = String(season);
            option.textContent = season + '/' + String(season + 1).slice(-2);
            if (season === currentSeason) {
                option.selected = true;
            }
            select.appendChild(option);
        }
    }

    async function loadStandings() {
        const leagueSelect = document.getElementById('standingsLeague');
        const seasonSelect = document.getElementById('standingsSeason');
        const messageEl = document.getElementById('standingsMessage');
        const tableEl = document.getElementById('standingsTable');
        const cacheInfoEl = document.getElementById('standingsCacheInfo');

        const league = leagueSelect ? leagueSelect.value : LEAGUES[0].code;
        const season = seasonSelect ? seasonSelect.value : '';
        const currentSeason = getCurrentSeasonStartYear();

        if (messageEl) {
            messageEl.textContent = 'Loading standings...';
            messageEl.classList.remove('is-error');
            messageEl.hidden = false;
        }

        if (tableEl) {
            tableEl.hidden = true;
        }

        if (cacheInfoEl) {
            cacheInfoEl.textContent = '';
        }

        try {
            const params = new URLSearchParams({ league: league, season: season });
            // MODIFIED FOR LARAVEL API
            const response = await fetch('/api/standings?' + params.toString(), {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });

            const result = await response.json();
            if (!response.ok || !result || result.ok !== true || !result.data) {
                throw new Error((result && result.message) || 'Failed to load standings.');
            }

            renderStandings(result.data);

            if (cacheInfoEl) {
                if (result.cached) {
                    cacheInfoEl.textContent = 'Cached current season data. Last updated: ' + formatDateTime(result.updatedAt);
                } else if (Number(season) === currentSeason) {
                    cacheInfoEl.textContent = 'Current season data was refreshed from the third-party API.';
                } else {
                    cacheInfoEl.textContent = 'Historical season is always loaded live from the third-party API.';
                }
            }

            if (messageEl) {
                messageEl.hidden = true;
            }

            if (tableEl) {
                tableEl.hidden = false;
            }
        } catch (error) {
            if (messageEl) {
                messageEl.textContent = error.message || 'Could not load standings.';
                messageEl.classList.add('is-error');
                messageEl.hidden = false;
            }
        }
    }

    function renderStandings(payload) {
        const competitionNameEl = document.getElementById('standingsCompetitionName');
        const competitionInfoEl = document.getElementById('standingsCompetitionInfo');
        const seasonInfoEl = document.getElementById('standingsSeasonInfo');
        const emblemEl = document.getElementById('standingsCompetitionEmblem');
        const bodyEl = document.getElementById('standingsBody');

        const competition = payload.competition || {};
        const area = payload.area || {};
        const season = payload.season || {};

        const standings = Array.isArray(payload.standings) ? payload.standings : [];
        const selectedStanding = standings.find((item) => item.type === 'TOTAL') || standings[0] || {};
        const rows = Array.isArray(selectedStanding.table) ? selectedStanding.table : [];

        if (competitionNameEl) {
            competitionNameEl.textContent = competition.name || 'League standings';
        }

        if (competitionInfoEl) {
            const pieces = [];
            if (area.name) pieces.push(area.name);
            if (competition.code) pieces.push(competition.code);
            if (selectedStanding.stage) pieces.push(selectedStanding.stage.replaceAll('_', ' '));
            competitionInfoEl.textContent = pieces.join(' • ');
        }

        if (seasonInfoEl) {
            const seasonStart = formatDate(season.startDate);
            const seasonEnd = formatDate(season.endDate);
            let text = '';
            if (seasonStart && seasonEnd) {
                text = seasonStart + ' to ' + seasonEnd;
            }
            if (season.currentMatchday) {
                text += (text ? ' • ' : '') + 'Matchday ' + season.currentMatchday;
            }
            if (season.winner && season.winner.name) {
                text += (text ? ' • ' : '') + 'Winner: ' + season.winner.name;
            }
            seasonInfoEl.textContent = text;
        }

        if (emblemEl) {
            if (competition.emblem) {
                emblemEl.src = competition.emblem;
                emblemEl.hidden = false;
            } else {
                emblemEl.hidden = true;
            }
        }

        if (!bodyEl) return;
        bodyEl.innerHTML = '';

        rows.forEach((row) => {
            const tr = document.createElement('tr');
            tr.innerHTML = [
                '<td>' + safe(row.position) + '</td>',
                '<td><div class="standings-team">' +
                    (row.team && row.team.crest ? '<img src="' + safeAttr(row.team.crest) + '" alt="' + safeAttr(row.team.name || 'team') + '">' : '') +
                    '<div><strong>' + safe(row.team && row.team.name) + '</strong>' +
                    '<small>' + safe((row.team && row.team.shortName) || (row.team && row.team.tla) || '') + '</small></div>' +
                '</div></td>',
                '<td>' + safe(row.playedGames) + '</td>',
                '<td>' + safe(row.won) + '</td>',
                '<td>' + safe(row.draw) + '</td>',
                '<td>' + safe(row.lost) + '</td>',
                '<td>' + safe(row.goalsFor) + '</td>',
                '<td>' + safe(row.goalsAgainst) + '</td>',
                '<td>' + safe(row.goalDifference) + '</td>',
                '<td><strong>' + safe(row.points) + '</strong></td>',
                '<td>' + safe(row.form || '-') + '</td>',
            ].join('');
            bodyEl.appendChild(tr);
        });
    }

    function safe(value) {
        return escapeHtml(value == null ? '' : String(value));
    }

    function safeAttr(value) {
        return escapeHtml(String(value == null ? '' : value));
    }

    function escapeHtml(input) {
        return input
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatDate(value) {
        if (!value) return '';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';
        return date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
    }

    function formatDateTime(value) {
        if (!value) return 'unknown';
        const date = new Date(String(value).replace(' ', 'T'));
        if (Number.isNaN(date.getTime())) return value;
        return date.toLocaleString();
    }
})();
