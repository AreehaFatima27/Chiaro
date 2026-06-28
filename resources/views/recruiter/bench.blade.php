<!DOCTYPE html>
<html>
<head>
    <title>Verified Bench — Chiaro</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #fff; border-bottom: 1px solid #D9D3CB; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #2A2422; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #B85042; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #D9D3CB; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; color: #2A2422; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 2rem; }
        .back-link { color: #5C544F; text-decoration: none; font-size: 0.9rem; margin-bottom: 1rem; display: inline-block; }
        .back-link:hover { color: #B85042; }
        .header { background: #fff; border: 1px solid #D9D3CB; border-radius: 12px; padding: 1.8rem; margin-bottom: 1.5rem; }
        .verified-pill { display: inline-block; background: #E5C2BB; color: #B85042; padding: 0.3rem 0.8rem; border-radius: 15px; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.03em; margin-bottom: 0.6rem; }
        h1 { font-size: 1.6rem; margin: 0 0 0.4rem; }
        .job-meta { color: #5C544F; }
        .subtitle { color: #5C544F; margin: 0.8rem 0 0; font-size: 0.95rem; }
        .summary-bar { background: #F3EEE6; padding: 0.7rem 1.2rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; color: #5C544F; }
        .summary-bar strong { color: #B85042; font-size: 1.05rem; }
        .candidate-card { background: #fff; border: 1px solid #D9D3CB; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; transition: transform 0.15s; }
        .candidate-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .candidate-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
        .candidate-name { font-size: 1.15rem; font-weight: 600; }
        .candidate-email { color: #5C544F; font-size: 0.85rem; margin-top: 0.2rem; }
        .candidate-meta { color: #5C544F; font-size: 0.85rem; margin-top: 0.3rem; }
        .match-badge { padding: 0.4rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.95rem; white-space: nowrap; }
        .match-high { background: #DCEEDB; color: #2D5B2C; }
        .match-mid { background: #FAEEDA; color: #7A4E1F; }
        .match-low { background: #F5DDDD; color: #7A2D2D; }
        .skills-row { margin-top: 0.6rem; font-size: 0.88rem; }
        .skills-label { color: #5C544F; font-weight: 500; margin-right: 0.5rem; }
        .skill-pill { display: inline-block; padding: 0.2rem 0.7rem; border-radius: 12px; font-size: 0.8rem; margin: 0.15rem 0.2rem 0.15rem 0; }
        .matched-row .skill-pill { background: #DCEEDB; color: #2D5B2C; }
        .missing-row .skill-pill { background: #F5DDDD; color: #7A2D2D; }
        .empty { color: #5C544F; padding: 3rem; text-align: center; background: #fff; border-radius: 12px; border: 1px dashed #D9D3CB; }
        .empty strong { color: #2A2422; display: block; margin-bottom: 0.5rem; font-size: 1.05rem; }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro · Recruiter</span>
        <div>
            <a href="{{ route('recruiter.dashboard') }}">Dashboard</a>
            <a href="{{ route('recruiter.jobs.new') }}">Post Job</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <a href="{{ route('recruiter.dashboard') }}" class="back-link">← Back to dashboard</a>

        {{-- Header --}}
        <div class="header">
            <div class="verified-pill">★ VERIFIED BENCH</div>
            <h1>Pre-matched candidates for: {{ $job['title'] }}</h1>
            <div class="job-meta">{{ $job['company'] }} · {{ $job['location'] }} · {{ $job['job_type'] }}</div>
            <p class="subtitle">These candidates have skills matching this job at 30% or higher, ranked by match strength.</p>
        </div>

        {{-- Summary bar --}}
        <div class="summary-bar">
            Showing <strong>{{ count($candidates) }}</strong> matched candidate{{ count($candidates) === 1 ? '' : 's' }}
            @if (count($candidates) > 0)
                · Top match: <strong>{{ $candidates[0]['match_percentage'] }}%</strong>
            @endif
        </div>

        {{-- Candidate list --}}
        @forelse ($candidates as $c)
            <div class="candidate-card">
                <div class="candidate-header">
                    <div>
                        <div class="candidate-name">{{ $c['full_name'] }}</div>
                        <div class="candidate-email">{{ $c['email'] }}</div>
                        <div class="candidate-meta">{{ $c['total_skills'] }} skill{{ $c['total_skills'] === 1 ? '' : 's' }} on profile · Joined {{ \Carbon\Carbon::parse($c['created_at'])->diffForHumans() }}</div>
                    </div>
                    @php
                        $pct = $c['match_percentage'];
                        $cls = $pct >= 70 ? 'match-high' : ($pct >= 40 ? 'match-mid' : 'match-low');
                    @endphp
                    <div class="match-badge {{ $cls }}">{{ $pct }}% match</div>
                </div>

                @if (count($c['matched_skills']) > 0)
                    <div class="skills-row matched-row">
                        <span class="skills-label">✓ Skills they have:</span>
                        @foreach ($c['matched_skills'] as $s)
                            <span class="skill-pill">{{ $s }}</span>
                        @endforeach
                    </div>
                @endif

                @if (count($c['missing_skills']) > 0)
                    <div class="skills-row missing-row">
                        <span class="skills-label">✗ Skills they're missing:</span>
                        @foreach ($c['missing_skills'] as $s)
                            <span class="skill-pill">{{ $s }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="empty">
                <strong>No matched candidates yet</strong>
                Candidates need to add skills matching this job at 30% or higher. As more users join Chiaro, they'll surface here automatically.
            </div>
        @endforelse
    </div>
</body>
</html>