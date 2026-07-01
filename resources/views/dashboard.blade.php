@extends('layout')

@section('title', 'Recruiter Dashboard')

@section('content')
<div class="container">

    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Welcome, {{ $name }}</h1>
            <p class="text-muted">{{ $company }}</p>
        </div>
        <a href="{{ route('recruiter.jobs.new') }}" class="btn-primary">Post a new job</a>
    </div>

    <div class="stats-row" style="grid-template-columns: repeat(2, 1fr);">
        <div class="stat-card">
            <span class="stat-number">{{ $totalJobs }}</span>
            <span class="stat-label">Posted jobs</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $totalApps }}</span>
            <span class="stat-label">Total applications</span>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">Your posted jobs</h2>

        <div class="job-list">
            @forelse ($jobs as $job)
                <div class="job-card">
                    <div class="job-card-top">
                        <div class="job-info">
                            <h3 class="job-title">{{ $job->title }}</h3>
                            <p class="job-meta">{{ $job->location }} | {{ $job->job_type }} | {{ $job->app_count }} {{ $job->app_count === 1 ? 'application' : 'applications' }}</p>
                        </div>
                    </div>

                    <div class="job-card-footer">
                        <a href="{{ route('recruiter.jobs.applications', $job->job_id) }}" class="btn-ghost btn-sm">View applications ({{ $job->app_count }})</a>
                        <a href="{{ route('recruiter.jobs.bench', $job->job_id) }}" class="btn-primary btn-sm">View verified bench</a>
                    </div>
                </div>
            @empty
                <div class="card text-center">
                    <p class="text-muted">You have not posted any jobs yet.</p>
                    <a href="{{ route('recruiter.jobs.new') }}" class="btn-primary btn-sm mt-md">Post your first job</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection