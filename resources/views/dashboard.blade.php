<!DOCTYPE html>
<html>
<head>
    <title>Dashboard — Chiaro</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #FBF7F2;
            color: #2A2422;
            margin: 0;
            padding: 0;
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
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.8rem; margin-bottom: 0.3rem; }
        .subtitle { color: #5C544F; margin-bottom: 2rem; }
        .job-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .job-card {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .job-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-color: #B85042;
        }
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        .job-title { font-size: 1.2rem; font-weight: 600; margin-bottom: 0.3rem; }
        .job-meta { color: #5C544F; font-size: 0.9rem; }
        .match-badge {
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        .match-high { background: #DCEEDB; color: #2D5B2C; }
        .match-mid { background: #FAEEDA; color: #7A4E1F; }
        .match-low { background: #F5DDDD; color: #7A2D2D; }
        .skills-section { margin-top: 0.8rem; font-size: 0.9rem; }
        .skills-label { color: #5C544F; font-weight: 500; margin-right: 0.5rem; }
        .skill-pill {
            display: inline-block;
            background: #F3EEE6;
            color: #2A2422;
            padding: 0.2rem 0.7rem;
            border-radius: 12px;
            font-size: 0.8rem;
            margin: 0.15rem 0.2rem 0.15rem 0;
        }
        .matched-section .skill-pill { background: #DCEEDB; color: #2D5B2C; }
        .missing-section .skill-pill { background: #F5DDDD; color: #7A2D2D; }
        .no-skills-banner {
            background: #fff;
            border: 1px solid #E5C2BB;
            border-left: 4px solid #B85042;
            padding: 1.2rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .no-skills-banner h3 {
            margin: 0 0 0.4rem;
            color: #B85042;
            font-size: 1.05rem;
        }
        .no-skills-banner p { margin: 0; color: #5C544F; }
        .no-skills-banner a {
            color: #B85042;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid #B85042;
        }
        .browse-label {
            color: #5C544F;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.8rem;
        }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro</span>
        <div>
            <a href="/dashboard">Dashboard</a>
            <a href="/skills">My Skills</a>
            <a href="{{ route('profile') }}">My Profile</a>
            <a href="{{ route('applications.mine') }}">My Applications</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @php
            $hasSkills = collect($jobs)->sum(fn($j) => count($j['matched_skills'])) > 0;
        @endphp

        <h1>Hi {{ $name }} 👋</h1>

        @if ($hasSkills)
            <p class="subtitle">Here are jobs matched to your skills, ranked by best fit.</p>
        @else
            <p class="subtitle">Browse available jobs across all industries.</p>

            <div class="no-skills-banner">
                <h3>Add your skills to see matched jobs</h3>
                <p>Once you add skills to your profile, Chiaro will rank jobs by how well they fit you and show what you're missing. <a href="/skills">Add skills now →</a></p>
            </div>

            <p class="browse-label">All jobs · {{ count($jobs) }} available</p>
        @endif

        @forelse ($jobs as $job)
            <a href="{{ route('jobs.show', $job['job_id']) }}" class="job-link">
                <div class="job-card">
                    <div class="job-header">
                        <div>
                            <div class="job-title">{{ $job['title'] }}</div>
                            <div class="job-meta">{{ $job['company'] }} · {{ $job['location'] }} · {{ $job['job_type'] }}</div>
                        </div>

                        @if ($hasSkills)
                            @php
                                $pct = $job['match_percentage'];
                                $cls = $pct >= 70 ? 'match-high' : ($pct >= 40 ? 'match-mid' : 'match-low');
                            @endphp
                            <div class="match-badge {{ $cls }}">{{ $pct }}% match</div>
                        @endif
                    </div>

                    @if ($hasSkills && count($job['matched_skills']) > 0)
                        <div class="skills-section matched-section">
                            <span class="skills-label">✓ You have:</span>
                            @foreach ($job['matched_skills'] as $s)
                                <span class="skill-pill">{{ $s }}</span>
                            @endforeach
                        </div>
                    @endif

                    @if ($hasSkills && count($job['missing_skills']) > 0)
                        <div class="skills-section missing-section">
                            <span class="skills-label">✗ You need:</span>
                            @foreach ($job['missing_skills'] as $s)
                                <span class="skill-pill">{{ $s }}</span>
                            @endforeach
                        </div>
                    @endif

                    @if (!$hasSkills && count($job['missing_skills']) > 0)
                        <div class="skills-section">
                            <span class="skills-label">Required:</span>
                            @foreach ($job['missing_skills'] as $s)
                                <span class="skill-pill">{{ $s }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </a>
        @empty
            <p>No jobs found.</p>
        @endforelse
    </div>
</body>
</html>