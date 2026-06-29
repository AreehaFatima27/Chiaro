<!DOCTYPE html>
<html>
<head>
    <title>Recruiter Dashboard — Chiaro</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #fff; border-bottom: 1px solid #D9D3CB; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #2A2422; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #B85042; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #D9D3CB; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; color: #2A2422; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.8rem; margin-bottom: 0.3rem; }
        .subtitle { color: #5C544F; margin-bottom: 0.5rem; }
        .company { color: #5C544F; margin-bottom: 2rem; font-size: 0.95rem; }
        .stats-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card { background: #fff; border: 1px solid #D9D3CB; border-radius: 12px; padding: 1.3rem 1.5rem; }
        .stat-number { font-size: 2rem; font-weight: 700; color: #B85042; line-height: 1; margin-bottom: 0.3rem; }
        .stat-label { color: #5C544F; font-size: 0.9rem; }
        .post-btn { display: inline-block; background: #B85042; color: #fff; padding: 0.7rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 500; margin-bottom: 2rem; }
        .post-btn:hover { background: #A04535; }
        .job-card { background: #fff; border: 1px solid #D9D3CB; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .job-title { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.2rem; }
        .job-meta { color: #5C544F; font-size: 0.85rem; }
        .empty { color: #5C544F; padding: 3rem; text-align: center; background: #fff; border-radius: 12px; border: 1px dashed #D9D3CB; }
        h2 { font-size: 1.2rem; margin: 1.5rem 0 1rem; }
        .alert { background: #DCEEDB; color: #2D5B2C; padding: 0.7rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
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
        @if (session('success'))<div class="alert">{{ session('success') }}</div>@endif

        <h1>Welcome, {{ Auth::user()->full_name }} 👋</h1>
        <p class="company">{{ Auth::user()->company_name }}</p>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-number">{{ count($jobs) }}</div>
                <div class="stat-label">Posted jobs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ collect($jobs)->sum('app_count') }}</div>
                <div class="stat-label">Total applications</div>
            </div>
        </div>

        <a href="{{ route('recruiter.jobs.new') }}" class="post-btn">+ Post a New Job</a>

        <h2>Your Posted Jobs</h2>

        @forelse ($jobs as $job)
            <div class="job-card">
                <div style="flex: 1;">
                    <div class="job-title">{{ $job->title }}</div>
                    <div class="job-meta">{{ $job->location }} · {{ $job->job_type }} · {{ $job->app_count }} applications</div>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('recruiter.jobs.applications', $job->job_id) }}" style="background: #fff; color: #B85042; border: 1px solid #B85042; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">Applications ({{ $job->app_count }})</a>
                    <a href="{{ route('recruiter.jobs.bench', $job->job_id) }}" style="background: #B85042; color: #fff; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">★ View Bench</a>
                </div>
            </div>
        @empty
            <div class="empty">You haven't posted any jobs yet. <br>Click "Post a New Job" to get started.</div>
        @endforelse
    </div>
</body>
</html>