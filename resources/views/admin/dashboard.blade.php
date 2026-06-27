<!DOCTYPE html>
<html>
<head>
    <title>Admin — Chiaro</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #2A2422; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #fff; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #E5C2BB; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #5C544F; color: #fff; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.8rem; margin-bottom: 1.5rem; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: #fff; border: 1px solid #D9D3CB; padding: 1.2rem; border-radius: 12px; text-align: center; }
        .stat-card-link { text-decoration: none; color: inherit; display: block; transition: transform 0.15s; }
        .stat-card-link:hover { transform: translateY(-2px); }
        .stat-num { font-size: 2rem; font-weight: 600; color: #B85042; }
        .stat-label { color: #5C544F; font-size: 0.85rem; }
        .pending-alert { background: #FAEEDA; border-left: 4px solid #C97B3F; padding: 1rem 1.5rem; border-radius: 8px; margin-bottom: 1.5rem; color: #7A4E1F; }
        .pending-alert a { color: #B85042; font-weight: 600; }
        .action-card { background: #fff; border: 1px solid #D9D3CB; padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; }
        .action-card a { color: #B85042; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro · Admin</span>
        <div>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users') }}">Users</a>
            <a href="{{ route('admin.jobs') }}">Jobs</a>
            <a href="{{ route('admin.applications') }}">Applications</a>
            <a href="{{ route('admin.recruiters') }}">Recruiters</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <h1>Admin Control Panel</h1>

        @if ($pendingRecruiters > 0)
            <div class="pending-alert">
                <strong>{{ $pendingRecruiters }} recruiter{{ $pendingRecruiters > 1 ? 's' : '' }} awaiting approval</strong> ·
                <a href="{{ route('admin.recruiters') }}">Review now →</a>
            </div>
        @endif

        <div class="stats">
    <a href="{{ route('admin.users') }}" class="stat-card-link">
        <div class="stat-card"><div class="stat-num">{{ $totalUsers }}</div><div class="stat-label">Total users</div></div>
    </a>
    <a href="{{ route('admin.jobs') }}" class="stat-card-link">
        <div class="stat-card"><div class="stat-num">{{ $totalJobs }}</div><div class="stat-label">Active jobs</div></div>
    </a>
    <a href="{{ route('admin.applications') }}" class="stat-card-link">
        <div class="stat-card"><div class="stat-num">{{ $totalApps }}</div><div class="stat-label">Applications</div></div>
    </a>
    <a href="{{ route('admin.recruiters') }}" class="stat-card-link">
        <div class="stat-card"><div class="stat-num">{{ $pendingRecruiters }}</div><div class="stat-label">Pending recruiters</div></div>
    </a>
         </div>

        <div class="action-card">
            <h3>Quick Actions</h3>
            <p><a href="{{ route('admin.recruiters') }}">Review pending recruiters →</a></p>
        </div>
    </div>
</body>
</html>