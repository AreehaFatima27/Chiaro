 <!DOCTYPE html>
<html>
<head>
    <title>My Applications — Chiaro</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #fff; border-bottom: 1px solid #D9D3CB; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #2A2422; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #B85042; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #D9D3CB; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; color: #2A2422; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.8rem; margin-bottom: 0.3rem; }
        .subtitle { color: #5C544F; margin-bottom: 2rem; }

        .stats { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .stat-pill {
            background: #fff;
            border: 1px solid #D9D3CB;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            color: #5C544F;
        }
        .stat-pill strong { color: #2A2422; font-weight: 600; }

        .app-card {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .app-card a.job-link { text-decoration: none; color: inherit; display: block; }
        .app-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-color: #B85042; }
        .app-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .job-title { font-size: 1.15rem; font-weight: 600; }
        .job-meta { color: #5C544F; font-size: 0.9rem; margin-top: 0.3rem; }
        .applied-when { color: #5C544F; font-size: 0.8rem; margin-top: 0.4rem; }
        .right-col { display: flex; flex-direction: column; align-items: flex-end; gap: 0.6rem; }
        .match-badge { padding: 0.3rem 0.8rem; border-radius: 15px; font-weight: 600; font-size: 0.85rem; white-space: nowrap; }
        .match-high { background: #DCEEDB; color: #2D5B2C; }
        .match-mid { background: #FAEEDA; color: #7A4E1F; }
        .match-low { background: #F5DDDD; color: #7A2D2D; }
        .status-pill { display: inline-block; padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em; white-space: nowrap; }
        .status-pending { background: #FAEEDA; color: #7A4E1F; }
        .status-reviewed { background: #D9E3DC; color: #2D5B2C; }
        .status-accepted { background: #DCEEDB; color: #2D5B2C; }
        .status-rejected { background: #F5DDDD; color: #A04545; }
        .empty {
            color: #5C544F;
            padding: 3rem;
            text-align: center;
            background: #fff;
            border-radius: 12px;
            border: 1px dashed #D9D3CB;
        }
        .empty a { color: #B85042; font-weight: 600; text-decoration: none; border-bottom: 1px solid #B85042; }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro</span>
        <div>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('skills') }}">My Skills</a>
            <a href="{{ route('applications.mine') }}">My Applications</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <h1>My Applications</h1>
        <p class="subtitle">Track every job you've applied to and the current status.</p>

        @php
            $statusCounts = [
                'pending' => 0,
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
            <div class="stats">
                <div class="stat-pill"><strong>{{ count($applications) }}</strong> total</div>
                <div class="stat-pill"><strong>{{ $statusCounts['pending'] }}</strong> pending</div>
                <div class="stat-pill"><strong>{{ $statusCounts['reviewed'] }}</strong> reviewed</div>
                <div class="stat-pill"><strong>{{ $statusCounts['accepted'] }}</strong> accepted</div>
                <div class="stat-pill"><strong>{{ $statusCounts['rejected'] }}</strong> rejected</div>
            </div>
        @endif

        @forelse ($applications as $app)
            <div class="app-card">
                <a href="{{ route('jobs.show', $app->job_id) }}" class="job-link">
                    <div class="app-header">
                        <div>
                            <div class="job-title">{{ $app->title }}</div>
                            <div class="job-meta">{{ $app->company }} · {{ $app->location }} · {{ $app->job_type }}</div>
                            <div class="applied-when">Applied {{ \Carbon\Carbon::parse($app->applied_at)->diffForHumans() }}</div>
                        </div>
                        <div class="right-col">
                            @php
                                $pct = $app->match_percentage;
                                $cls = $pct >= 70 ? 'match-high' : ($pct >= 40 ? 'match-mid' : 'match-low');
                            @endphp
                            <span class="match-badge {{ $cls }}">{{ $pct }}% match</span>
                            <span class="status-pill status-{{ $app->status }}">{{ $app->status }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="empty">
                You haven't applied to any jobs yet.<br>
                <a href="{{ route('dashboard') }}">Browse jobs →</a>
            </div>
        @endforelse
    </div>
</body>
</html>
