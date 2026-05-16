<x-app-layout>
    <x-slot name="title">Admin Dashboard</x-slot>
<div class="container" style="margin-top: var(--sp-2xl); padding-bottom: var(--sp-2xl);">

    {{-- Page header --}}
    <div style="margin-bottom: var(--sp-xl);">
        <div style="display: flex; align-items: center; gap: var(--sp-sm); margin-bottom: var(--sp-sm);">
            <span class="badge" style="background: rgba(255,171,64,0.12); color: var(--amber); border: 1px solid rgba(255,171,64,0.25);">
                ADMIN
            </span>
        </div>
        <h1 class="section-title">Dashboard</h1>
        <p style="color: var(--text-secondary);">Platform overview and user management</p>
    </div>

    {{-- Statistics cards --}}
    <div class="admin-stats">
        <div class="admin-stat-card">
            <span class="admin-stat-card__icon">👥</span>
            <div>
                <span class="admin-stat-card__value">{{ number_format($totalUsers) }}</span>
                <span class="admin-stat-card__label">Total Users</span>
            </div>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-card__icon">🎯</span>
            <div>
                <span class="admin-stat-card__value">{{ number_format($totalPredictions) }}</span>
                <span class="admin-stat-card__label">Total Predictions</span>
            </div>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-card__icon">📊</span>
            <div>
                <span class="admin-stat-card__value">
                    {{ $totalUsers > 0 ? number_format($totalPredictions / $totalUsers, 1) : '0' }}
                </span>
                <span class="admin-stat-card__label">Avg per User</span>
            </div>
        </div>
    </div>

    {{-- Users table --}}
    <div style="margin-top: var(--sp-xl);">
        <h2 style="font-family: var(--font-display); font-size: 28px; color: var(--text-white); letter-spacing: 0.04em; margin-bottom: var(--sp-md);">
            Registered Users
        </h2>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-right">Points</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $u)
                        <tr>
                            <td class="admin-table__rank">{{ $users->firstItem() + $index }}</td>
                            <td>
                                <div class="user-info">
                                    <div class="admin-table-avatar">
                                        <span>{{ strtoupper(substr($u->username, 0, 1)) }}</span>
                                    </div>
                                    <span class="username">{{ $u->username }}</span>
                                </div>
                            </td>
                            <td style="color: var(--text-secondary);">{{ $u->email }}</td>
                            <td>
                                @if($u->role === 'admin')
                                    <span class="badge" style="background: rgba(255,171,64,0.12); color: var(--amber); border: 1px solid rgba(255,171,64,0.25);">
                                        admin
                                    </span>
                                @else
                                    <span class="badge" style="background: rgba(68,138,255,0.1); color: var(--info); border: 1px solid rgba(68,138,255,0.25);">
                                        user
                                    </span>
                                @endif
                            </td>
                            <td class="text-right points-cell">{{ $u->total_points }}</td>
                            <td style="color: var(--text-secondary); font-size: 13px;">
                                {{ $u->created_at->format('M j, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: var(--sp-xl);">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
            <div style="margin-top: var(--sp-lg); display: flex; justify-content: center;">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    /* ===== ADMIN DASHBOARD STYLES ===== */
    .admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: var(--sp-md);
    }

    .admin-stat-card {
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: var(--r-lg);
        padding: var(--sp-lg);
        display: flex;
        align-items: center;
        gap: var(--sp-md);
        transition: border-color var(--t-mid), transform var(--t-mid);
    }

    .admin-stat-card:hover {
        border-color: var(--green-bright);
        transform: translateY(-2px);
    }

    .admin-stat-card__icon {
        font-size: 32px;
        flex-shrink: 0;
    }

    .admin-stat-card__value {
        display: block;
        font-family: var(--font-display);
        font-size: 36px;
        color: var(--text-white);
        line-height: 1;
    }

    .admin-stat-card__label {
        display: block;
        font-size: 12px;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-top: 2px;
    }

    /* Table */
    .admin-table-wrap {
        overflow-x: auto;
        border: 1px solid var(--card-border);
        border-radius: var(--r-lg);
        background: var(--card-bg);
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 640px;
    }

    .admin-table th,
    .admin-table td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--card-border);
        text-align: left;
        white-space: nowrap;
    }

    .admin-table th {
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: rgba(0, 0, 0, 0.15);
    }

    .admin-table tbody tr:last-child td {
        border-bottom: none;
    }

    .admin-table tbody tr:hover {
        background: rgba(0, 230, 118, 0.03);
    }

    .admin-table__rank {
        font-weight: 700;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .admin-table-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--green-bright), var(--green-dark));
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-family: var(--font-display);
        font-size: 14px;
        color: #000;
    }
</style>
@endpush
</x-app-layout>
