<!DOCTYPE html>
<html>
<head>
    <title>Post a Job — Chiaro</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #fff; border-bottom: 1px solid #D9D3CB; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #2A2422; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #B85042; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #D9D3CB; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; color: #2A2422; }
        .container { max-width: 720px; margin: 2rem auto; padding: 0 2rem; }
        h1 { font-size: 1.6rem; margin-bottom: 1.5rem; }
        .card { background: #fff; border: 1px solid #D9D3CB; border-radius: 12px; padding: 1.8rem; }
        label { display: block; font-size: 0.9rem; color: #5C544F; margin-top: 1rem; margin-bottom: 0.3rem; font-weight: 500; }
        input, textarea, select { width: 100%; padding: 0.6rem 0.8rem; border: 1px solid #D9D3CB; border-radius: 6px; font-family: inherit; font-size: 0.95rem; box-sizing: border-box; }
        textarea { min-height: 100px; resize: vertical; }
        .skills-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.4rem 0.8rem; max-height: 280px; overflow-y: auto; border: 1px solid #D9D3CB; border-radius: 8px; padding: 0.8rem; margin-top: 0.3rem; }
        .skill-row { display: flex; align-items: center; padding: 0.2rem 0; }
        .skill-row input { width: auto; margin-right: 0.5rem; }
        .skill-row label { margin: 0; font-size: 0.88rem; color: #2A2422; font-weight: 400; cursor: pointer; }
        .category-header { grid-column: 1 / -1; font-size: 0.75rem; text-transform: uppercase; color: #B85042; font-weight: 600; letter-spacing: 0.05em; margin-top: 0.8rem; padding-bottom: 0.3rem; border-bottom: 1px solid #F3EEE6; }
        .submit-btn { background: #B85042; color: #fff; padding: 0.8rem 2rem; border: none; border-radius: 8px; font-size: 1rem; font-weight: 500; cursor: pointer; margin-top: 1.5rem; }
        .submit-btn:hover { background: #A04535; }
        .error { color: #A04545; font-size: 0.85rem; margin-top: 0.5rem; }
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
        <h1>Post a New Job</h1>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('recruiter.jobs.store') }}">
                @csrf
                <label>Job Title</label>
                <input type="text" name="title" required placeholder="e.g. Junior Marketing Executive" value="{{ old('title') }}">

                <label>Location</label>
                <input type="text" name="location" required placeholder="e.g. Lahore, Pakistan" value="{{ old('location') }}">

                <label>Job Type</label>
                <select name="job_type" required>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Internship">Internship</option>
                    <option value="Remote">Remote</option>
                </select>

                <label>Job Description</label>
                <textarea name="description" required placeholder="Describe the role, responsibilities, and what you're looking for...">{{ old('description') }}</textarea>

                <label>Required Skills (select all that apply)</label>
                <div class="skills-grid">
                    @foreach ($skillsByCategory as $category => $skills)
                        <div class="category-header">{{ $category }}</div>
                        @foreach ($skills as $skill)
                            <div class="skill-row">
                                <input type="checkbox" name="skill_ids[]" value="{{ $skill->skill_id }}" id="skill_{{ $skill->skill_id }}">
                                <label for="skill_{{ $skill->skill_id }}">{{ $skill->skill_name }}</label>
                            </div>
                        @endforeach
                    @endforeach
                </div>

                <button type="submit" class="submit-btn">Post Job</button>
            </form>
        </div>
    </div>
</body>
</html>