<!DOCTYPE html>
<html>
<head>
    <title>{{ $job['title'] }} — Chiaro</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #FBF7F2;
            color: #2A2422;
            margin: 0;
            line-height: 1.6;
        }
        .nav {
            background: #fff;
            border-bottom: 1px solid #D9D3CB;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav a { color: #2A2422; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #B85042; font-size: 1.2rem; }
        .logout-btn {
            background: none;
            border: 1px solid #D9D3CB;
            padding: 0.4rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            color: #2A2422;
        }
        .container { max-width: 800px; margin: 2rem auto; padding: 0 2rem; }
        .back-link {
            color: #5C544F;
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: inline-block;
        }
        .back-link:hover { color: #B85042; }
        .job-header {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }
        .job-title { font-size: 1.8rem; font-weight: 600; margin-bottom: 0.3rem; }
        .job-meta {
            color: #5C544F;
            font-size: 1rem;
            margin-bottom: 1.2rem;
        }
        .match-badge {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.8rem;
        }
        .match-high { background: #DCEEDB; color: #2D5B2C; }
        .match-mid { background: #FAEEDA; color: #7A4E1F; }
        .match-low { background: #F5DDDD; color: #7A2D2D; }
        .verified-badge {
            display: inline-block;
            background: #E5C2BB;
            color: #B85042;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-left: 0.5rem;
            font-weight: 500;
        }
        .card {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        h2 { font-size: 1.2rem; margin: 0 0 0.8rem; }
        .description {
            color: #2A2422;
            white-space: pre-wrap;
        }
        .skills-list {
            margin-top: 0.5rem;
        }
        .skill-pill {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.9rem;
            margin: 0.2rem 0.3rem 0.2rem 0;
        }
        .matched .skill-pill { background: #DCEEDB; color: #2D5B2C; }
        .missing .skill-pill { background: #F5DDDD; color: #7A2D2D; }
        .neutral .skill-pill { background: #F3EEE6; color: #2A2422; }
        .apply-section {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
        }
        .apply-btn {
            background: #B85042;
            color: #fff;
            border: none;
            padding: 0.8rem 2.5rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            font-family: inherit;
        }
        .apply-btn:hover { background: #A04535; }
        .applied-state {
            background: #DCEEDB;
            color: #2D5B2C;
            padding: 1rem;
            border-radius: 8px;
            font-weight: 500;
        }
        .alert {
            background: #DCEEDB;
            color: #2D5B2C;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-info {
            background: #FAEEDA;
            color: #7A4E1F;
        }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro</span>
        <div>
            <a href="/dashboard">Dashboard</a>
            <a href="/skills">My Skills</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <a href="/dashboard" class="back-link">← Back to dashboard</a>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        {{-- Job header --}}
        <div class="job-header">
            <h1 class="job-title">{{ $job['title'] }}</h1>
            <div class="job-meta">
                {{ $job['company'] }} · {{ $job['location'] }} · {{ $job['job_type'] }}
            </div>

            @php
                $pct = $job['match_percentage'];
                $cls = $pct >= 70 ? 'match-high' : ($pct >= 40 ? 'match-mid' : 'match-low');
            @endphp

            @if (count($job['required_skills']) > 0)
                <div>
                    <span class="match-badge {{ $cls }}">{{ $pct }}% match</span>
                    <span class="verified-badge">★ Verified job</span>
                </div>
            @endif
        </div>

        {{-- Description --}}
        <div class="card">
            <h2>About this role</h2>
            <p class="description">{{ $job['description'] ?? 'No description provided.' }}</p>
        </div>

        {{-- Skills you have --}}
        @if (count($job['matched_skills']) > 0)
            <div class="card matched">
                <h2>✓ Skills you have ({{ count($job['matched_skills']) }})</h2>
                <div class="skills-list">
                    @foreach ($job['matched_skills'] as $skill)
                        <span class="skill-pill">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Skills missing --}}
        @if (count($job['missing_skills']) > 0)
            <div class="card missing">
                <h2>✗ Skills to learn ({{ count($job['missing_skills']) }})</h2>
                <div class="skills-list">
                    @foreach ($job['missing_skills'] as $skill)
                        <span class="skill-pill">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- No user skills yet --}}
        @if (count($job['matched_skills']) === 0 && count($job['missing_skills']) > 0)
            <div class="card neutral">
                <h2>Required skills</h2>
                <div class="skills-list">
                    @foreach ($job['required_skills'] as $skill)
                        <span class="skill-pill">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Apply section --}}
        <div class="apply-section">
            @if ($hasApplied)
                <div class="applied-state">
                    ✓ You've applied to this job. We'll notify you when the recruiter responds.
                </div>
            @else
                <form method="POST" action="{{ route('jobs.apply', $job['job_id']) }}">
                    @csrf
                    <button type="submit" class="apply-btn">Apply Now</button>
                </form>
            @endif
        </div>
    </div>
</body>
</html>