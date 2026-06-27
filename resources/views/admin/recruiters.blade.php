<!DOCTYPE html>
<html>
<head>
    <title>Pending Recruiters — Chiaro Admin</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #2A2422; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #fff; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #E5C2BB; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #5C544F; color: #fff; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.6rem; margin-bottom: 1.5rem; }
        .alert { background: #DCEEDB; color: #2D5B2C; padding: 0.7rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .recruiter-card { background: #fff; border: 1px solid #D9D3CB; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; }
        .recruiter-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .recruiter-name { font-weight: 600; font-size: 1.1rem; }
        .recruiter-company { color: #B85042; font-weight: 500; }
        .recruiter-meta { color: #5C544F; font-size: 0.85rem; margin-top: 0.3rem; }
        .actions { display: flex; gap: 0.5rem; }
        .btn-approve, .btn-reject { padding: 0.5rem 1.2rem; border: none; border-radius: 6px; font-family: inherit; font-weight: 500; cursor: pointer; font-size: 0.9rem; }
        .btn-approve { background: #5B8C5A; color: #fff; }
        .btn-reject { background: #fff; color: #A04545; border: 1px solid #A04545; }
        .empty { color: #5C544F; font-style: italic; padding: 2rem; text-align: center; background: #fff; border-radius: 12px; border: 1px dashed #D9D3CB; }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro · Admin</span>
        <div>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.recruiters') }}">Recruiters</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <h1>Pending Recruiter Approvals</h1>

        @if (session('success'))<div class="alert">{{ session('success') }}</div>@endif

        @forelse ($recruiters as $r)
            <div class="recruiter-card">
                <div class="recruiter-header">
                    <div>
                        <div class="recruiter-name">{{ $r->full_name }}</div>
                        <div class="recruiter-company">{{ $r->company_name }}</div>
                        <div class="recruiter-meta">{{ $r->email }} · Signed up {{ \Carbon\Carbon::parse($r->created_at)->diffForHumans() }}</div>
                    </div>
                    <div class="actions">
                        <form method="POST" action="{{ route('admin.recruiters.approve', $r->user_id) }}">
                            @csrf
                            <button type="submit" class="btn-approve">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.recruiters.reject', $r->user_id) }}">
                            @csrf
                            <button type="submit" class="btn-reject">Reject</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty">No pending recruiter approvals. 🎉</div>
        @endforelse
    </div>
</body>
</html>