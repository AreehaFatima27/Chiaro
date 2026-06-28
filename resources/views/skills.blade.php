<!DOCTYPE html>
<html>
<head>
    <title>My Skills — Chiaro</title>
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
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.8rem; margin-bottom: 0.3rem; }
        .subtitle { color: #5C544F; margin-bottom: 2rem; }
        .card {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        h2 { font-size: 1.2rem; margin: 0 0 1rem; }
        .my-skill {
            display: inline-flex;
            align-items: center;
            background: #DCEEDB;
            color: #2D5B2C;
            padding: 0.35rem 0.7rem 0.35rem 0.9rem;
            border-radius: 20px;
            margin: 0.2rem 0.3rem 0.2rem 0;
            font-size: 0.9rem;
        }
        .my-skill-level {
            font-size: 0.75rem;
            color: #5C7A5C;
            margin-left: 0.4rem;
        }
        .remove-btn {
            background: none;
            border: none;
            color: #2D5B2C;
            cursor: pointer;
            margin-left: 0.5rem;
            font-size: 1.1rem;
            padding: 0 0.2rem;
            line-height: 1;
        }
        .remove-btn:hover { color: #A04545; }
        .empty-skills {
            color: #5C544F;
            font-style: italic;
            padding: 1rem 0;
        }
        .category {
            margin-bottom: 1.5rem;
        }
        .category-name {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #5C544F;
            margin-bottom: 0.6rem;
            font-weight: 600;
        }
        .add-skill-form {
            display: flex;
            gap: 0.6rem;
            align-items: center;
            background: #F3EEE6;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .add-skill-form select, .add-skill-form button {
            padding: 0.5rem 0.7rem;
            border: 1px solid #D9D3CB;
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.9rem;
            background: #fff;
        }
        .add-skill-form select { flex: 1; }
        .add-skill-form button {
            background: #B85042;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }
        .add-skill-form button:hover { background: #A04535; }
        .skill-badge-available {
            display: inline-block;
            background: #F3EEE6;
            color: #2A2422;
            padding: 0.25rem 0.7rem;
            border-radius: 12px;
            margin: 0.15rem 0.2rem 0.15rem 0;
            font-size: 0.85rem;
        }
        .alert {
            background: #DCEEDB;
            color: #2D5B2C;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-error { background: #F5DDDD; color: #7A2D2D; }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro</span>
        <div>
            <a href="/dashboard">Dashboard</a>
            <a href="/skills">My Skills</a>
            <a href="{{ route('applications.mine') }}">My Applications</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <h1>My Skills</h1>
        <p class="subtitle">Add skills you have. The more accurate, the better your matches.</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error){{ $error }}<br>@endforeach
            </div>
        @endif

        {{-- Current skills --}}
        <div class="card">
            <h2>Your skills ({{ count($userSkills) }})</h2>

            @if (count($userSkills) === 0)
                <p class="empty-skills">You haven't added any skills yet. Add your first one below.</p>
            @else
                @foreach ($userSkills as $skill)
                    <span class="my-skill">
                        {{ $skill->skill_name }}
                        <span class="my-skill-level">· {{ $skill->proficiency_level }}</span>
                        <form method="POST" action="{{ route('skills.remove') }}" style="display:inline;">
                            @csrf
                            <input type="hidden" name="skill_id" value="{{ $skill->skill_id }}">
                            <button type="submit" class="remove-btn" title="Remove">×</button>
                        </form>
                    </span>
                @endforeach
            @endif
        </div>

        {{-- Add new skill --}}
        <div class="card">
            <h2>Add a skill</h2>
            <form method="POST" action="{{ route('skills.add') }}" class="add-skill-form">
                @csrf
                <select name="skill_id" required>
                    <option value="">Choose a skill...</option>
                    @foreach ($skillsByCategory as $category => $skills)
                        <optgroup label="{{ $category }}">
                            @foreach ($skills as $skill)
                                @if (!in_array($skill->skill_id, $userSkillIds))
                                    <option value="{{ $skill->skill_id }}">{{ $skill->skill_name }}</option>
                                @endif
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <select name="proficiency_level" required>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate" selected>Intermediate</option>
                    <option value="Advanced">Advanced</option>
                </select>
                <button type="submit">Add</button>
            </form>
        </div>

        {{-- Browse skills by category --}}
        <div class="card">
            <h2>All available skills</h2>
            @foreach ($skillsByCategory as $category => $skills)
                <div class="category">
                    <div class="category-name">{{ $category }}</div>
                    @foreach ($skills as $skill)
                        <span class="skill-badge-available">{{ $skill->skill_name }}</span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>