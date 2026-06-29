@extends('layout')

@section('title', 'Sign in')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <h1 class="auth-title">Welcome back</h1>
        <p class="auth-subtitle">Sign in to continue to your dashboard.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-input"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                required
                autofocus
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
                    placeholder="Your password"
                    required
                    style="padding-right: 70px;"
                >
                <button
                    type="button"
                    onclick="togglePw('password', this)"
                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--color-text-muted); cursor: pointer; font-size: 0.8rem; font-family: var(--font-sans);"
                >Show</button>
            </div>
        </div>

        <button type="submit" class="btn-primary btn-full btn-lg">Sign in</button>
    </form>

    <div class="auth-divider">
        Don't have an account?
    </div>

    <div class="flex gap-sm" style="justify-content: center;">
        <a href="{{ route('register') }}" class="btn-ghost btn-sm">Sign up as jobseeker</a>
        <a href="{{ route('recruiter.register') }}" class="btn-ghost btn-sm">Sign up as recruiter</a>
    </div>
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