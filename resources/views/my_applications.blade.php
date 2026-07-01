@extends('layout')

@section('title', 'My Applications')

@section('content')
<div class="container">

    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">My Applications</h1>
            <p class="text-muted">Track every job you have applied to and the current status.</p>
        </div>
    </div>

    @php
        $statusCounts = [
            'pending'  => 0,
            'reviewed' => 0,
            'accepted' => 0,
            'rejected' => 0,
        ];
        foreach ($applications as $a) {
            if (isset($statusCounts[$a->status])) {
                $statusCounts[$a->status]++;
            }
        }
    @endphp

    @if (count($applications) > 0)
        <div class="stats-row" style="grid-template-columns: repeat(5, 1fr);">
            <div class="stat-card">
                <span class="stat-number">{{ count($applications) }}</span>
                <span class="stat-label">Total applied</span>
            </div>
            <div class="stat-card">
                <span class="stat-number" style="color: var(--color-match-mid);">{{ $statusCounts['pending'] }}</span>
                <span class="stat-label">Pending</span>
            </div>
            <div class="stat-card">
                <span class="stat-number" style="color: var(--color-secondary);">{{ $statusCounts['reviewed'] }}</span>
                <span class="stat-label">Reviewed</span>
            </div>
            <div class="stat-card">
                <span class="stat-number" style="color: var(--color-match-high);">{{ $statusCounts['accepted'] }}</span>
                <span class="stat-label">Accepted</span>
            </div>
            <div class="stat-card">
                <span class="stat-number" style="color: var(--color-match-low);">{{ $statusCounts['rejected'] }}</span>
                <span class="stat-label">Rejected</span>
            </div>
        </div>
    @endif

    <div class="section">
        <h2 class="section-title">All applications</h2>

        <div class="applications-list">
            @forelse ($applications as $app)
                <a href="{{ route('jobs.show', $app->job_id) }}" style="text-decoration: none; color: inherit; display: block;">
                    <div class="application-card">

                        <div class="application-left">
                            <div>
                                <h3 class="job-title">{{ $app->title }}</h3>
                                <p class="job-company">{{ $app->company }}</p>
                                <p class="job-meta">{{ $app->location }} | {{ $app->job_type }}</p>
                                <p class="job-meta">Applied {{ \Carbon\Carbon::parse($app->applied_at)->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="application-right">
                            @php
                                $pct = $app->match_percentage;
                                $matchCls = $pct >= 70 ? 'badge-match-high' : ($pct >= 40 ? 'badge-match-mid' : 'badge-match-low');

                                $statusLabel = ucfirst($app->status);
                                $statusCls = match($app->status) {
                                    'pending'  => 'badge-warning',
                                    'reviewed' => 'badge-neutral',
                                    'accepted' => 'badge-success',
                                    'rejected' => 'badge-danger',
                                    default    => 'badge-neutral',
                                };
                            @endphp
                            <span class="match-badge {{ $matchCls }}">{{ $pct }}% match</span>
                            <span class="badge {{ $statusCls }}">{{ $statusLabel }}</span>
                        </div>

                    </div>
                </a>
            @empty
                <div class="card text-center">
                    <p class="text-muted">You have not applied to any jobs yet.</p>
                    <a href="{{ route('dashboard') }}" class="btn-primary btn-sm mt-md">Browse jobs</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection