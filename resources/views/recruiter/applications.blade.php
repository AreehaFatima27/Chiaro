<!DOCTYPE html>
<html>
<head>
    <title>Applications — Chiaro Recruiter</title>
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
        h1 { font-size: 1.5rem; margin: 0 0 0.4rem; }
        .header p { color: #5C544F; margin: 0; }
        .alert { background: #DCEEDB; color: #2D5B2C; padding: 0.7rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .app-card { background: #fff; border: 1px solid #D9D3CB; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; }
        .app-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .applicant-name { font-size: 1.1rem; font-weight: 600; }
        .applicant-email { color: #5C544F; font-size: 0.85rem; margin-top: 0.2rem; }
        .applied-when { color: #5C544F; font-size: 0.8rem; margin-top: 0.3rem; }
        .match-badge { padding: 0.4rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.9rem; white-space: nowrap; }
        .match-high { background: #DCEEDB; color: #2D5B2C; }
        .match-mid { background: #FAEEDA; color: #7A4E1F; }
        .match-low { background: #F5DDDD; color: #7A2D2D; }
        .status-bar { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #F3EEE6; display: flex; justify-content: space-between; align-items: center; }
        .status-pill { display: inline-block; padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em; }
        .status-pending { background: #FAEEDA; color: #7A4E1F; }
        .status-reviewed { background: #D9E3DC; color: #2D5B2C; }
        .status-accepted { background: #DCEEDB; color: #2D5B2C; }
        .status-rejected { background: #F5DDDD; color: #A04545; }
        .actions { display: flex; gap: 0.4rem; }
        .btn { padding: 0.4rem 1rem; border: none; border-radius: 6px; font-family: inherit; font-weight: 500; font-size: 0.85rem; cursor: pointer; }
        .btn-review { background: #fff; color: #5C544F; border: 1px solid #D9D3CB; }
        .btn-accept { background: #5B8C5A; color: #fff; }
        .btn-reject { background: #fff; color: #A04545; border: 1px solid #A04545; }
        .btn:hover { opacity: 0.9; }
        .empty { color: #5C544F; padding: 3rem; text-align: center; background: #fff; border-radius: 12px; border: 1px dashed #D9D3CB; }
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

        @if (session('success'))<div class="alert">{{ session('success') }}</div>@endif

        <div class="header">
            <h1>Applications for: {{ $job->title }}</h1>
            <p>{{ count($applications) }} {{ count($applications) === 1 ? 'application' : 'applications' }}, sorted by best match.</p>
        </div>

        @forelse ($applications as $app)
            <div class="app-card">
                <div class="app-header">
                    <div>
                        <div class="applicant-name">{{ $app->full_name }}</div>
                        <div class="applicant-email">{{ $app->email }}</div>
                        <div class="applied-when">Applied {{ \Carbon\Carbon::parse($app->applied_at)->diffForHumans() }}</div>
                    </div>
                    @php
                        $pct = $app->match_percentage;
                        $cls = $pct >= 70 ? 'match-high' : ($pct >= 40 ? 'match-mid' : 'match-low');
                    @endphp
                    <div class="match-badge {{ $cls }}">{{ $pct }}% match</div>
                </div>

                <div class="status-bar">
                    <span class="status-pill status-{{ $app->status }}">{{ $app->status }}</span>

                    <div class="actions">
                        @if ($app->status !== 'reviewed' && $app->status !== 'accepted' && $app->status !== 'rejected')
                            <form method="POST" action="{{ route('recruiter.applications.status', $app->application_id) }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="status" value="reviewed">
                                <button type="submit" class="btn btn-review">Mark Reviewed</button>
                            </form>
                        @endif

                        @if ($app->status !== 'accepted')
                            <form method="POST" action="{{ route('recruiter.applications.status', $app->application_id) }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="status" value="accepted">
                                <button type="submit" class="btn btn-accept">Accept</button>
                            </form>
                        @endif

                        @if ($app->status !== 'rejected')
                            <form method="POST" action="{{ route('recruiter.applications.status', $app->application_id) }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-reject">Reject</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="empty">No applications yet. When jobseekers apply, they'll appear here.</div>
        @endforelse
    </div>
</body>
</html>