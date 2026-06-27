<!DOCTYPE html>
<html>
<head>
    <title>All Users — Chiaro Admin</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #2A2422; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #fff; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #E5C2BB; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #5C544F; color: #fff; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.6rem; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; border: 1px solid #D9D3CB; }
        th { background: #F3EEE6; color: #5C544F; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.8rem 1rem; text-align: left; font-weight: 600; }
        td { padding: 0.9rem 1rem; border-top: 1px solid #F3EEE6; font-size: 0.92rem; }
        tr:hover td { background: #FBF7F2; }
        .role-badge, .status-badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
        .role-admin { background: #2A2422; color: #fff; }
        .role-recruiter { background: #E5C2BB; color: #B85042; }
        .role-jobseeker { background: #D9E3DC; color: #2D5B2C; }
        .status-active { background: #DCEEDB; color: #2D5B2C; }
        .status-pending { background: #FAEEDA; color: #7A4E1F; }
        .status-rejected { background: #F5DDDD; color: #A04545; }
        .muted { color: #5C544F; font-size: 0.85rem; }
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
        <h1>All Users ({{ count($users) }})</h1>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Skills</th>
                    <th>Applications</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>
                            <strong>{{ $u->full_name }}</strong>
                            @if ($u->company_name)<br><span class="muted">{{ $u->company_name }}</span>@endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td><span class="role-badge role-{{ $u->role }}">{{ $u->role }}</span></td>
                        <td><span class="status-badge status-{{ $u->status }}">{{ $u->status }}</span></td>
                        <td>{{ $u->skill_count }}</td>
                        <td>{{ $u->app_count }}</td>
                        <td class="muted">{{ \Carbon\Carbon::parse($u->created_at)->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>