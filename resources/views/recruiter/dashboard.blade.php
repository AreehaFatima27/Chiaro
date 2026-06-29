@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="container">

    @php
        $hasSkills = collect($jobs)->sum(fn($j) => count($j['matched_skills'])) > 0;
    @endphp

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Hi {{ $name }} 👋</h1>
            @if ($hasSkills)
                <p class="text-muted">Here are jobs matched to your skills, ranked by best fit.</p>
            @else
                <p class="text-muted">Browse available jobs across all industries.</p>
            @endif
        </div>
    </div>

    {{-- No skills banner (only shown if user has no skills) --}}
    @if (!$hasSkills)
        <div class="card mb-lg" style="border-left: 3px solid var(--color-primary); background: #FFFAF8;">
            <h3 class="card-title" style="color: var(--color-primary); margin-bottom: var(--space-xs);">
                Add your skills to see matched jobs
            </h3>
            <p class="text-muted text-small mb-md">
                Once you add skills to your profile, Chiaro will rank jobs by how well they fit you and show what you're missing.
            </p>
            <a href="{{ route('skills') }}" class="btn-primary btn-sm">Add skills now</a>
        </div>
    @endif

    {{-- Stats row --}}
    @if ($hasSkills)
        @php
            $high = collect($jobs)->filter(fn($j) => $j['match_percentage'] >= 70)->count();
            $mid  = collect($jobs)->filter(fn($j) => $j['match_percentage'] >= 40 && $j['match_percentage'] < 70)->count();
            $total = count($jobs);
        @endphp
        <div class="stats-row" style="grid-template-columns: repeat(3, 1fr);">
            <div class="stat-card">
                <span class="stat-number">{{ $total }}</span>
                <span class="stat-label">Jobs available</span>
            </div>
            <div class="stat-card">
                <span class="stat-number" style="color: var(--color-match-high);">{{ $high }}</span>
                <span class="stat-label">Strong matches (70%+)</span>
            </div>
            <div class="stat-card">
                <span class="stat-number" style="color: var(--color-match-mid);">{{ $mid }}</span>
                <span class="stat-label">Good matches (40-69%)</span>
            </div>
        </div>
    @endif

    {{-- Job listings --}}
    <div class="section">
        <h2 class="section-title">
            @if ($hasSkills) Matched jobs @else All jobs ({{ count($jobs) }} available) @endif
        </h2>

        <div class="job-list">
            @forelse ($jobs as $job)
                <a href="{{ route('jobs.show', $job['job_id']) }}" style="text-decoration: none; color: inherit; display: block;">
                    <div class="job-card">

                        <div class="job-card-top">
                            <div class="job-info">
                                <h3 class="job-title">{{ $job['title'] }}</h3>
                                <p class="job-company">{{ $job['company'] }}</p>
                                <p class="job-meta">📍 {{ $job['location'] }} · 💼 {{ $job['job_type'] }}</p>
                            </div>

                            @if ($hasSkills)
                                @php
                                    $pct = $job['match_percentage'];
                                    $cls = $pct >= 70 ? 'badge-match-high' : ($pct >= 40 ? 'badge-match-mid' : 'badge-match-low');
                                @endphp
                                <div class="match-badge {{ $cls }}">{{ $pct }}% match</div>
                            @endif
                        </div>

                        {{-- Matched skills --}}
                        @if ($hasSkills && count($job['matched_skills']) > 0)
                            <div style="margin-bottom: var(--space-sm);">
                                <p class="text-small text-muted" style="margin-bottom: var(--space-xs);">✓ You have:</p>
                                <div class="job-skills">
                                    @foreach ($job['matched_skills'] as $s)
                                        <span class="badge badge-success">{{ $s }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Missing skills --}}
                        @if ($hasSkills && count($job['missing_skills']) > 0)
                            <div style="margin-bottom: var(--space-sm);">
                                <p class="text-small text-muted" style="margin-bottom: var(--space-xs);">✗ You need:</p>
                                <div class="job-skills">
                                    @foreach ($job['missing_skills'] as $s)
                                        <span class="badge badge-danger">{{ $s }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- If user has no skills, show all required as neutral --}}
                        @if (!$hasSkills && count($job['missing_skills']) > 0)
                            <div>
                                <p class="text-small text-muted" style="margin-bottom: var(--space-xs);">Required skills:</p>
                                <div class="job-skills">
                                    @foreach ($job['missing_skills'] as $s)
                                        <span class="badge">{{ $s }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>
                </a>
            @empty
                <div class="card text-center">
                    <p class="text-muted">No jobs available right now.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection