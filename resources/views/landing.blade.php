@extends('layout')

@section('title', 'Chiaro — Match. Learn. Land.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-text">
                <div class="hero-badge">🚀 AI-powered job matching</div>
                <h1 class="hero-title">Know exactly where<br>you stand.</h1>
                <p class="hero-subtitle">Chiaro compares your skills against every job and tells you your exact match percentage — and what to learn next to close the gap.</p>
                <p class="hero-tagline">Match. Learn. Land.</p>
            </div>
            <div class="hero-visual">
                <div class="hero-card">
                    <div class="hero-card-top">
                        <div>
                            <p class="hero-card-title">Frontend Developer</p>
                            <p class="hero-card-company">Nexus Technologies · Lahore</p>
                        </div>
                        <span class="match-badge badge-match-high" style="font-size:1rem; padding:8px 18px;">85%</span>
                    </div>
                    <div class="hero-meter">
                        <div class="match-meter-bar">
                            <div class="match-meter-fill" style="width:85%; background-color: var(--color-match-high);"></div>
                        </div>
                    </div>
                    <div class="hero-skills">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-success">JavaScript</span>
                        <span class="badge badge-danger">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                    <p class="hero-card-hint">📚 Learn React + TypeScript to reach 100%</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== ROLE SELECTION (the ONLY signup CTA) ===== --}}
<section class="role-selection" style="padding-block: var(--space-2xl); background: var(--color-surface-alt); border-bottom: 0.5px solid var(--color-border);">
    <div class="container">
        <div class="text-center mb-lg">
            <h2>Get started</h2>
            <p class="text-muted">Two paths into Chiaro. Pick yours.</p>
        </div>
        <div class="grid-2" style="max-width: 900px; margin-inline: auto;">

            {{-- Jobseeker card --}}
            <div class="card" style="padding: var(--space-xl); text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: var(--space-md);">🎯</div>
                <h3 class="card-title" style="font-size: 1.25rem; margin-bottom: var(--space-sm);">I'm looking for a job</h3>
                <p class="text-muted text-small mb-lg">Build your skill profile. See your match percentage for every job. Find out exactly what to learn next.</p>
                <a href="{{ route('register') }}" class="btn-primary btn-full">Sign up as jobseeker</a>
            </div>

            {{-- Recruiter card --}}
            <div class="card" style="padding: var(--space-xl); text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: var(--space-md);">🏢</div>
                <h3 class="card-title" style="font-size: 1.25rem; margin-bottom: var(--space-sm);">I'm hiring talent</h3>
                <p class="text-muted text-small mb-lg">Post a job. Instantly see pre-matched candidates from our verified bench. Stop scrolling through unqualified applications.</p>
                <a href="{{ route('recruiter.register') }}" class="btn-primary btn-full">Sign up as recruiter</a>
            </div>

        </div>
        <p class="text-center text-muted text-small mt-lg">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </p>
    </div>
</section>

{{-- ===== HOW IT WORKS ===== --}}
<section class="how-it-works">
    <div class="container">
        <div class="text-center mb-lg">
            <h2>How Chiaro works</h2>
            <p class="text-muted">Three steps to your next job.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">01</div>
                <h3 class="step-title">Add your skills</h3>
                <p class="text-muted text-small">Tell Chiaro what you know and your proficiency level. Takes 2 minutes.</p>
            </div>
            <div class="step-card">
                <div class="step-number">02</div>
                <h3 class="step-title">See your matches</h3>
                <p class="text-muted text-small">Every job gets a match percentage based on your exact skill profile.</p>
            </div>
            <div class="step-card">
                <div class="step-number">03</div>
                <h3 class="step-title">Know what to learn</h3>
                <p class="text-muted text-small">See exactly which skills you're missing for each job. No guessing.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== DIFFERENTIATOR ===== --}}
<section class="differentiator">
    <div class="container">
        <div class="diff-inner">
            <div class="diff-text">
                <h2>Not just another job board.</h2>
                <p class="text-muted">LinkedIn shows you jobs. Chiaro tells you where you stand for each one — and what to do about it.</p>
                <ul class="diff-list">
                    <li>✅ Transparent match percentage for every job</li>
                    <li>✅ See exactly which skills you're missing</li>
                    <li>✅ Get found by recruiters before you even apply</li>
                    <li>✅ Recruiter approval &amp; verified bench</li>
                </ul>
            </div>
            <div class="diff-visual">
                <div class="card">
                    <h3 class="card-title mb-md">Your skill gap report</h3>
                    <div class="diff-job">
                        <span class="diff-job-title">React Developer</span>
                        <span class="match-badge badge-match-mid">62%</span>
                    </div>
                    <hr class="divider">
                    <p class="text-small text-muted mb-md">Skills to learn to reach 100%:</p>
                    <div class="job-skills">
                        <span class="badge badge-danger">React</span>
                        <span class="badge badge-danger">Redux</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                    <hr class="divider">
                    <div class="diff-job">
                        <span class="diff-job-title">UI/UX Designer</span>
                        <span class="match-badge badge-match-high">88%</span>
                    </div>
                    <hr class="divider">
                    <p class="text-small text-muted mb-md">Skills to learn to reach 100%:</p>
                    <div class="job-skills">
                        <span class="badge badge-danger">Adobe XD</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection