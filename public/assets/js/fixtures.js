(function() {
    'use strict';

    let currentPage = 1;
    let currentLeague = 'PL';      // api_league_id (league code)
    let currentStatus = 'TIMED';

    const container = document.getElementById('fixtures-container');
    const paginationContainer = document.getElementById('pagination-controls');
    const leagueFilter = document.getElementById('league-filter');
    const statusFilter = document.getElementById('status-filter');
    const leagueTitle = document.getElementById('league-title');
    const leagueLogo = document.getElementById('league-logo');

    // Helper: get CSRF token (not strictly needed for GET, but good practice)
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.content : '';
    }

    async function loadFixtures(page = 1) {
        if (!container) return;

        container.innerHTML = `
            <div id="loading-state" style="grid-column: 1 / -1; text-align: center; padding: var(--sp-2xl); background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg);">
                <div class="badge badge-upcoming" style="margin-bottom: var(--sp-md);">Loading...</div>
                <p style="color: var(--text-secondary);">Fetching the latest fixtures…</p>
            </div>
        `;
        if (paginationContainer) paginationContainer.innerHTML = '';

        try {
            const url = `/api/fixtures?league=${currentLeague}&status=${currentStatus}&page=${page}&per_page=12`;
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(data.error || 'Failed to load fixtures');
            }

            container.innerHTML = '';
            container.className = 'grid-2-col';

            // Update league logo and title
            if (leagueLogo && data.league_logo) {
                leagueLogo.src = data.league_logo;
                leagueLogo.style.display = 'block';
            } else if (leagueLogo) {
                leagueLogo.style.display = 'none';
            }
            if (leagueTitle && leagueFilter) {
                const selectedText = leagueFilter.options[leagueFilter.selectedIndex]?.text || 'Football';
                leagueTitle.textContent = `${selectedText} Fixtures`;
            }

            if (!data.fixtures || data.fixtures.length === 0) {
                container.innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: var(--sp-xl); color: var(--text-secondary);">No fixtures found for the selected criteria.</div>`;
                return;
            }

            data.fixtures.forEach(match => {
                const status = match.status;
                let badgeHtml = '';
                if (status === 'IN_PLAY' || status === 'PAUSED') {
                    badgeHtml = '<span class="badge badge-live">Live</span>';
                } else if (status === 'SCHEDULED' || status === 'TIMED') {
                    badgeHtml = '<span class="badge badge-upcoming">Upcoming</span>';
                } else if (status === 'FINISHED') {
                    badgeHtml = '<span class="badge badge-fulltime">Full Time</span>';
                } else if (status === 'POSTPONED') {
                    badgeHtml = '<span class="badge badge-postponed">Postponed</span>';
                } else {
                    badgeHtml = `<span class="badge badge-postponed">${status}</span>`;
                }

                const homeScore = match.home_score !== null ? match.home_score : '';
                const awayScore = match.away_score !== null ? match.away_score : '';
                let scoreDisplay = '';
                let scoreClass = '';
                if (status === 'SCHEDULED' || status === 'TIMED') {
                    scoreDisplay = 'VS';
                } else {
                    scoreDisplay = `${homeScore} - ${awayScore}`;
                    scoreClass = 'style="font-size: 32px; color: var(--text-white); font-weight: bold;"';
                }

                let actionBtnHtml = '';
                if (['SCHEDULED', 'TIMED', 'POSTPONED'].includes(status)) {
                    actionBtnHtml = `<button class="btn btn-primary" style="width:100%;justify-content:center" onclick="window.location.href='${window.location.origin}/predictions/fixture/${match.fixture_id}'">Predict Score</button>`;
                } else if (status === 'IN_PLAY' || status === 'PAUSED') {
                    actionBtnHtml = `<button class="btn" style="width:100%;justify-content:center;background:var(--card-border);color:var(--text-secondary);cursor:not-allowed;" disabled>Match Live</button>`;
                } else {
                    actionBtnHtml = `<button class="btn" style="width:100%;justify-content:center;background:var(--card-border);color:var(--text-secondary);cursor:not-allowed;" disabled>Match Finished</button>`;
                }

                const matchDate = new Date(match.date);
                const timeString = isNaN(matchDate) ? 'TBD' : matchDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                const dateString = isNaN(matchDate) ? '' : matchDate.toLocaleDateString([], { month: 'short', day: 'numeric' });

                const card = document.createElement('div');
                card.className = 'match-card';
                card.innerHTML = `
                    <div class="match-card-top">
                        ${badgeHtml}
                        <span class="match-meta">${dateString} ${timeString} UTC &bull; Matchday ${match.matchday || '-'}</span>
                    </div>
                    <div class="match-teams" style="justify-content:center">
                        <div class="team" style="text-align: center; flex: 1;">
                            <div class="team-crest" style="margin: 0 auto; width: 60px; height: 60px;">
                                <img src="${match.home_team_logo}" alt="${match.home_team_name}" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>
                            <div class="team-name" style="margin-top: 8px;">${match.home_team_name}</div>
                        </div>
                        <div class="score-vs" ${scoreClass} style="margin: 0 15px; align-self: center;">
                            ${scoreDisplay}
                        </div>
                        <div class="team" style="text-align: center; flex: 1;">
                            <div class="team-crest" style="margin: 0 auto; width: 60px; height: 60px;">
                                <img src="${match.away_team_logo}" alt="${match.away_team_name}" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>
                            <div class="team-name" style="margin-top: 8px;">${match.away_team_name}</div>
                        </div>
                    </div>
                    <div class="match-card-action">
                        ${actionBtnHtml}
                    </div>
                `;
                container.appendChild(card);
            });

            if (data.pagination && data.pagination.total_pages > 1 && paginationContainer) {
                renderPagination(data.pagination, page);
            }
        } catch (error) {
            console.error('Error loading fixtures:', error);
            container.innerHTML = `<div class="alert alert-error" style="grid-column: 1 / -1;"><span>✗</span><span>Failed to load fixtures.</span></div>`;
        }
    }

    function renderPagination(pagination, currentPageNum) {
        const { current_page, total_pages } = pagination;
        paginationContainer.innerHTML = '';

        const prevBtn = document.createElement('button');
        prevBtn.className = 'page-btn';
        prevBtn.innerHTML = '←';
        prevBtn.disabled = current_page === 1;
        prevBtn.onclick = () => { currentPage = current_page - 1; loadFixtures(currentPage); };
        paginationContainer.appendChild(prevBtn);

        for (let i = Math.max(1, current_page - 2); i <= Math.min(total_pages, current_page + 2); i++) {
            const pageBtn = document.createElement('button');
            pageBtn.className = `page-btn ${i === current_page ? 'active' : ''}`;
            pageBtn.textContent = i;
            if (i !== current_page) {
                pageBtn.onclick = () => { currentPage = i; loadFixtures(currentPage); };
            }
            paginationContainer.appendChild(pageBtn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.className = 'page-btn';
        nextBtn.innerHTML = '→';
        nextBtn.disabled = current_page === total_pages;
        nextBtn.onclick = () => { currentPage = current_page + 1; loadFixtures(currentPage); };
        paginationContainer.appendChild(nextBtn);
    }

    function updateTitle() {
        if (leagueTitle && leagueFilter) {
            const selectedText = leagueFilter.options[leagueFilter.selectedIndex]?.text || 'Football';
            leagueTitle.textContent = `${selectedText} Fixtures`;
        }
    }

    function init() {
        if (leagueFilter) {
            leagueFilter.addEventListener('change', (e) => {
                currentLeague = e.target.value;
                currentPage = 1;
                updateTitle();
                loadFixtures(currentPage);
            });
            currentLeague = leagueFilter.value;
        }

        if (statusFilter) {
            statusFilter.addEventListener('change', (e) => {
                currentStatus = e.target.value;
                currentPage = 1;
                loadFixtures(currentPage);
            });
            currentStatus = statusFilter.value;
        }

        updateTitle();
        loadFixtures(currentPage);
    }

    document.addEventListener('DOMContentLoaded', init);
})();