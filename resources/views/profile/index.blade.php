@extends('layout')

@section('title', 'My Profile')

@section('content')
<div class="container">

    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">My Profile</h1>
            <p class="text-muted">Build a complete profile so recruiters can find you.</p>
        </div>
    </div>

    {{-- ====== BASIC INFO ====== --}}
    <div class="section">
        <h2 class="section-title">Basic information</h2>
        <div class="card">
            <form method="POST" action="{{ route('profile.basic') }}">
                @csrf

                <div class="grid-2" style="gap: var(--space-md);">
                    <div class="form-group">
                        <label class="form-label" for="full_name">Full name</label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            class="form-input"
                            value="{{ old('full_name', $user->full_name) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Phone</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            class="form-input"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="+92 300 1234567"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bio">Bio</label>
                    <textarea
                        id="bio"
                        name="bio"
                        class="form-textarea"
                        rows="3"
                        placeholder="A short summary of who you are and what you do..."
                        maxlength="1000"
                    >{{ old('bio', $user->bio) }}</textarea>
                    <p class="form-hint">Max 1000 characters. Keep it focused and clear.</p>
                </div>

                <div class="grid-2" style="gap: var(--space-md);">
                    <div class="form-group">
                        <label class="form-label" for="linkedin_url">LinkedIn URL</label>
                        <input
                            type="url"
                            id="linkedin_url"
                            name="linkedin_url"
                            class="form-input"
                            value="{{ old('linkedin_url', $user->linkedin_url) }}"
                            placeholder="https://linkedin.com/in/your-handle"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="github_url">GitHub URL</label>
                        <input
                            type="url"
                            id="github_url"
                            name="github_url"
                            class="form-input"
                            value="{{ old('github_url', $user->github_url) }}"
                            placeholder="https://github.com/your-handle"
                        >
                    </div>
                </div>

                <div class="flex" style="justify-content: flex-end;">
                    <button type="submit" class="btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ====== EDUCATION ====== --}}
    <div class="section">
        <h2 class="section-title">Education</h2>

        @if (count($education) > 0)
            <div class="job-list" style="margin-bottom: var(--space-lg);">
                @foreach ($education as $edu)
                    <div class="card">
                        <div class="flex-between" style="align-items: flex-start; gap: var(--space-md);">
                            <div style="flex: 1;">
                                <h3 style="font-size: 1rem; font-weight: var(--fw-semibold); margin-bottom: var(--space-xs);">
                                    {{ $edu->degree }}@if($edu->field_of_study) <span class="text-muted" style="font-weight: var(--fw-regular);">in {{ $edu->field_of_study }}</span>@endif
                                </h3>
                                <p class="text-muted" style="font-size: 0.9rem; margin-bottom: var(--space-xs);">
                                    {{ $edu->institution }}
                                </p>
                                <p class="text-muted text-small">
                                    {{ $edu->start_year }} — {{ $edu->is_current ? 'Present' : ($edu->end_year ?? 'Present') }}
                                </p>
                                @if ($edu->description)
                                    <p class="text-small" style="margin-top: var(--space-sm);">{{ $edu->description }}</p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('profile.education.remove', $edu->education_id) }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-ghost btn-sm" style="color: var(--color-match-low); border-color: var(--color-match-low);" onclick="return confirm('Remove this education entry?')">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card text-center" style="border-style: dashed;">
                <p class="text-muted">No education added yet.</p>
            </div>
        @endif

        {{-- Add education form --}}
        <div class="card mt-md">
            <h3 class="card-title mb-md">Add education</h3>
            <form method="POST" action="{{ route('profile.education.add') }}">
                @csrf

                <div class="grid-2" style="gap: var(--space-md);">
                    <div class="form-group">
                        <label class="form-label" for="institution">Institution</label>
                        <input type="text" id="institution" name="institution" class="form-input" placeholder="e.g. UMT Sialkot" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="degree">Degree</label>
                        <input type="text" id="degree" name="degree" class="form-input" placeholder="e.g. BS Artificial Intelligence" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="field_of_study">Field of study (optional)</label>
                    <input type="text" id="field_of_study" name="field_of_study" class="form-input" placeholder="e.g. Computer Science">
                </div>

                <div class="grid-2" style="gap: var(--space-md);">
                    <div class="form-group">
                        <label class="form-label" for="start_year">Start year</label>
                        <input type="number" id="start_year" name="start_year" class="form-input" min="1950" max="2100" placeholder="2024" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="end_year">End year (or expected)</label>
                        <input type="number" id="end_year" name="end_year" class="form-input" min="1950" max="2100" placeholder="2028">
                    </div>
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_current" value="1">
                        I'm currently studying here
                    </label>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edu_description">Description (optional)</label>
                    <textarea name="description" id="edu_description" class="form-textarea" rows="2" maxlength="500" placeholder="Honors, projects, achievements..."></textarea>
                </div>

                <button type="submit" class="btn-primary">Add education</button>
            </form>
        </div>
    </div>

    {{-- ====== WORK HISTORY ====== --}}
    <div class="section">
        <h2 class="section-title">Work experience</h2>

        @if (count($workHistory) > 0)
            <div class="job-list" style="margin-bottom: var(--space-lg);">
                @foreach ($workHistory as $work)
                    <div class="card">
                        <div class="flex-between" style="align-items: flex-start; gap: var(--space-md);">
                            <div style="flex: 1;">
                                <h3 style="font-size: 1rem; font-weight: var(--fw-semibold); margin-bottom: var(--space-xs);">
                                    {{ $work->job_title }}
                                </h3>
                                <p class="text-muted" style="font-size: 0.9rem; margin-bottom: var(--space-xs);">
                                    {{ $work->company }}
                                </p>
                                <p class="text-muted text-small">
                                    {{ \Carbon\Carbon::parse($work->start_date)->format('M Y') }}
                                    —
                                    {{ $work->is_current ? 'Present' : ($work->end_date ? \Carbon\Carbon::parse($work->end_date)->format('M Y') : 'Present') }}
                                </p>
                                @if ($work->description)
                                    <p class="text-small" style="margin-top: var(--space-sm);">{{ $work->description }}</p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('profile.work.remove', $work->work_id) }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-ghost btn-sm" style="color: var(--color-match-low); border-color: var(--color-match-low);" onclick="return confirm('Remove this work experience?')">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card text-center" style="border-style: dashed;">
                <p class="text-muted">No work experience added yet.</p>
            </div>
        @endif

        {{-- Add work form --}}
        <div class="card mt-md">
            <h3 class="card-title mb-md">Add work experience</h3>
            <form method="POST" action="{{ route('profile.work.add') }}">
                @csrf

                <div class="grid-2" style="gap: var(--space-md);">
                    <div class="form-group">
                        <label class="form-label" for="company">Company</label>
                        <input type="text" id="company" name="company" class="form-input" placeholder="e.g. TechCorp PK" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="job_title">Job title</label>
                        <input type="text" id="job_title" name="job_title" class="form-input" placeholder="e.g. Frontend Developer Intern" required>
                    </div>
                </div>

                <div class="grid-2" style="gap: var(--space-md);">
                    <div class="form-group">
                        <label class="form-label" for="start_date">Start date</label>
                        <input type="date" id="start_date" name="start_date" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="end_date">End date</label>
                        <input type="date" id="end_date" name="end_date" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_current" value="1">
                        I currently work here
                    </label>
                </div>

                <div class="form-group">
                    <label class="form-label" for="work_description">Description (optional)</label>
                    <textarea name="description" id="work_description" class="form-textarea" rows="2" maxlength="500" placeholder="Key responsibilities and achievements..."></textarea>
                </div>

                <button type="submit" class="btn-primary">Add work experience</button>
            </form>
        </div>
    </div>

</div>
@endsection