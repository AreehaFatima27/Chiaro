<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Chiaro') — Match. Learn. Land.</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Global stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Page-specific styles --}}
    @yield('styles')
</head>
<body>
    {{-- ===== NAV ===== --}}
    <nav class="navbar">
        <div class="nav-inner">
            <a href="/" class="nav-logo">Chiaro</a>

            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>

            <ul class="nav-links" id="navLinks">
                @auth
                    @if(auth()->user()->role === 'jobseeker')
                        <li><a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a></li>
                        <li><a href="{{ route('skills') }}" class="nav-link">My Skills</a></li>
                        <li><a href="{{ route('profile') }}" class="nav-link">My Profile</a></li>
                        <li><a href="{{ route('applications.mine') }}" class="nav-link">Applications</a></li>
                    @elseif(auth()->user()->role === 'recruiter' && auth()->user()->status === 'active')
                        <li><a href="{{ route('recruiter.dashboard') }}" class="nav-link">Dashboard</a></li>
                        <li><a href="{{ route('recruiter.jobs.new') }}" class="nav-link">Post Job</a></li>
                    @elseif(auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a></li>
                        <li><a href="{{ route('admin.users') }}" class="nav-link">Users</a></li>
                        <li><a href="{{ route('admin.jobs') }}" class="nav-link">Jobs</a></li>
                        <li><a href="{{ route('admin.applications') }}" class="nav-link">Applications</a></li>
                        <li><a href="{{ route('admin.recruiters') }}" class="nav-link">Recruiters</a></li>
                    @endif

                    <li class="nav-user">
                        <span class="nav-username">{{ auth()->user()->full_name }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-ghost btn-sm">Log out</button>
                        </form>
                    </li>
                @endauth

                @guest
                    <li><a href="{{ route('login') }}" class="nav-link">Log in</a></li>
                    <li><a href="{{ route('register') }}" class="btn-primary btn-sm">Get started</a></li>
                @endguest
            </ul>
        </div>
    </nav>

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session('success'))
        <div class="container" style="margin-top: 20px;">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="container" style="margin-top: 20px;">
            <div class="alert alert-error">{{ session('error') }}</div>
        </div>
    @endif

    @if(session('info'))
        <div class="container" style="margin-top: 20px;">
            <div class="alert alert-info">{{ session('info') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container" style="margin-top: 20px;">
            <div class="alert alert-error">
                @foreach ($errors->all() as $error){{ $error }}<br>@endforeach
            </div>
        </div>
    @endif

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="footer">
        <div class="footer-inner">
            <span class="footer-logo">Chiaro</span>
            <p class="footer-tagline">Match. Learn. Land.</p>
            <p class="footer-copy">&copy; {{ date('Y') }} Chiaro · Project by Areeha Fatima &amp; Saba Khalil </p>
        </div>
    </footer>

    {{-- Mobile nav toggle --}}
    <script>
        const toggle = document.getElementById('navToggle');
        const links  = document.getElementById('navLinks');
        if (toggle) {
            toggle.addEventListener('click', () => {
                links.classList.toggle('open');
            });
        }
    </script>

    {{-- Page-specific scripts --}}
    @yield('scripts')
</body>
</html>