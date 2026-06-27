<!DOCTYPE html>
<html>
<head>
    <title>All Applications — Chiaro Admin</title>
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
        .match-badge { display: inline-block; padding: 0.3rem 0.7rem; border-radius: 15px; font-weight: 600; font-size: 0.85rem; }
        .match-high { background: #DCEEDB; color: #2D5B2C; }
        .match-mid { background: #FAEEDA; color: #7A4E1F; }
        .match-low { background: #F5DDDD; color: #7A2D2D; }
        .status-pending { background: #FAEEDA; color: #7A4E1F; padding: 0.2rem 0.6rem; border-radius: 10px; font-size: 0.75rem; font-weight: 600; }
        .status-reviewed { background: #D9E3DC; color: #2D5B2C; padding: 0.2rem 0.6rem; border-radius: 10px; font-size: 0.75rem; font-weight: 600; }
        .muted { color: #5C544F; font-size: 0.85rem; }
        .empty { color: #5C544F; font-style: italic; padding: 2rem; text-align: center; background: #fff; border-radius: 12px; border: 1px dashed #D9D3CB; }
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
        <h1>All Applications ({{ count($applications) }})</h1>

        @if (count($applications) === 0)
            <div class="empty">No applications yet. When jobseekers apply to jobs, they'll appear here.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Applied to</th>
                        <th>Company</th>
                        <th>Match</th>
                        <th>Status</th>
                        <th>Applied</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $a)
                        <tr>
                            <td><strong>{{ $a->applicant_name }}</strong></td>
                            <td class="muted">{{ $a->applicant_email }}</td>
                            <td>{{ $a->job_title }}</td>
                            <td>{{ $a->job_company }}</td>
                            <td>
                                @php
                                    $pct = $a->match_percentage;
                                    $cls = $pct >= 70 ? 'match-high' : ($pct >= 40 ? 'match-mid' : 'match-low');
                                @endphp
                                <span class="match-badge {{ $cls }}">{{ $pct }}%</span>
                            </td>
                            <td><span class="status-{{ $a->status }}">{{ $a->status }}</span></td>
                            <td class="muted">{{ \Carbon\Carbon::parse($a->applied_at)->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>