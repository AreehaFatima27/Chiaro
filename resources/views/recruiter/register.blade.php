@extends('layout')

@section('title', 'Become a recruiter')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <h1 class="auth-title">Become a recruiter</h1>
        <p class="auth-subtitle">Post jobs and discover pre-matched verified candidates.</p>
    </div>

    <div class="alert alert-info mb-lg">
        Your account will be reviewed by our admin team before activation. You'll be notified once approved.
    </div>

    <form method="POST" action="{{ route('recruiter.register') }}">
        @csrf

        <div class="form-group">
            <label for="full_name" class="form-label">Your full name</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                class="form-input"
                value="{{ old('full_name') }}"
                placeholder="Your name"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="company_name" class="form-label">Company name</label>
            <input
                type="text"
                id="company_name"
                name="company_name"
                class="form-input"
                value="{{ old('company_name') }}"
                placeholder="e.g. TechCorp PK"
                required
            >
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Work email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input"
                value="{{ old('email') }}"
                placeholder="hr@yourcompany.com"
                required
            >
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <div style="position: relative;">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input"
                    placeholder="At least 6 characters"
                    required
                    minlength="6"
                    style="padding-right: 70px;"
                >
                <button
                    type="button"
                    onclick="togglePw('password', this)"
                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--color-text-muted); cursor: pointer; font-size: 0.8rem; font-family: var(--font-sans);"
                >Show</button>
            </div>
        </div>

        <button type="submit" class="btn-primary btn-full btn-lg">Submit for approval</button>
    </form>

    <div class="auth-divider">
        Already have an account?
    </div>

    <div class="text-center">
        <a href="{{ route('login') }}" class="btn-ghost btn-sm">Sign in</a>
    </div>

    <hr class="divider" style="margin-block: var(--space-lg);">

    <p class="text-center text-small text-muted">
        Looking for a job? <a href="{{ route('register') }}">Sign up as jobseeker</a>
    </p>
</div>
@endsection

@section('scripts')
<script>
function togglePw(id, btn) {
    const i = document.getElementById(id);
    if (i.type === 'password') {
        i.type = 'text';
        btn.textContent = 'Hide';
    } else {
        i.type = 'password';
        btn.textContent = 'Show';
    }
}
</script>
@endsection