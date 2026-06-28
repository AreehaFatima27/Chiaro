<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chiaro — Match. Learn. Land.</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #FBF7F2;
            color: #2A2422;
            line-height: 1.6;
            min-height: 100vh;
        }
        .nav {
            background: #fff;
            border-bottom: 1px solid #D9D3CB;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-brand {
            font-size: 1.4rem;
            font-weight: 600;
            color: #B85042;
            text-decoration: none;
        }
        .nav-link {
            color: #2A2422;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
        }
        .nav-link:hover { color: #B85042; }

        /* Hero section */
        .hero {
            max-width: 900px;
            margin: 0 auto;
            padding: 4rem 2rem 3rem;
            text-align: center;
        }
        .hero h1 {
            font-size: 3.2rem;
            font-weight: 600;
            color: #2A2422;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }
        .hero .accent { color: #B85042; }
        .hero p.tagline {
            font-size: 1.4rem;
            color: #2A2422;
            margin-bottom: 0.6rem;
            font-weight: 500;
        }
        .hero p.subtitle {
            font-size: 1.1rem;
            color: #5C544F;
            max-width: 600px;
            margin: 0 auto;
            font-style: italic;
        }

        /* Two-card section */
        .role-section {
            max-width: 1000px;
            margin: 2rem auto 3rem;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        .role-card {
            background: #fff;
            border: 1px solid #D9D3CB;
            border-radius: 16px;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .role-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(184, 80, 66, 0.1);
            border-color: #B85042;
        }
        .role-card .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .role-card h3 {
            font-size: 1.4rem;
            margin-bottom: 0.6rem;
            color: #2A2422;
        }
        .role-card p {
            color: #5C544F;
            margin-bottom: 1.8rem;
            font-size: 0.95rem;
        }
        .btn {
            display: inline-block;
            padding: 0.8rem 1.8rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: background 0.15s;
            margin: 0.25rem;
        }
        .btn-primary { background: #B85042; color: #fff; }
        .btn-primary:hover { background: #A04535; }
        .btn-outline { background: transparent; color: #B85042; border: 1.5px solid #B85042; }
        .btn-outline:hover { background: #E5C2BB; }

        /* Features section */
        .features {
            background: #fff;
            border-top: 1px solid #D9D3CB;
            padding: 3rem 2rem;
        }
        .features-inner {
            max-width: 1100px;
            margin: 0 auto;
        }
        .features h2 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 2.5rem;
            color: #2A2422;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }
        .feature-card {
            text-align: center;
            padding: 1.2rem;
        }
        .feature-card .feat-icon {
            font-size: 2rem;
            margin-bottom: 0.6rem;
        }
        .feature-card h4 {
            font-size: 1.05rem;
            margin-bottom: 0.5rem;
            color: #2A2422;
        }
        .feature-card p {
            color: #5C544F;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            color: #5C544F;
            font-size: 0.85rem;
        }
        footer a { color: #B85042; text-decoration: none; }

        /* Mobile */
        @media (max-width: 720px) {
            .hero h1 { font-size: 2.2rem; }
            .hero p.tagline { font-size: 1.15rem; }
            .role-section { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    {{-- Nav --}}
    <nav class="nav">
        <a href="/" class="nav-brand">Chiaro</a>
        <a href="{{ route('login') }}" class="nav-link">Sign in →</a>
    </nav>

    {{-- Hero --}}
    <div class="hero">
        <h1><span class="accent">Match.</span> Learn. Land.</h1>
        <p class="tagline">Know exactly where you stand. Know exactly what to learn next.</p>
        <p class="subtitle">Skill-based job matching with full transparency. Built for people who deserve real answers.</p>
    </div>

    {{-- Two role paths --}}
    <div class="role-section">
        <div class="role-card">
            <div class="icon">🎯</div>
            <h3>I'm looking for a job</h3>
            <p>Build your skill profile. See your match percentage for every job. Find out exactly what to learn next.</p>
            <a href="{{ route('register') }}" class="btn btn-primary">Sign up free</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Sign in</a>
        </div>

        <div class="role-card">
            <div class="icon">🏢</div>
            <h3>I'm hiring talent</h3>
            <p>Post a job. Instantly see pre-matched candidates from our verified bench. Stop scrolling through unqualified applications.</p>
            <a href="{{ route('recruiter.register') }}" class="btn btn-primary">Sign up as recruiter</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Sign in</a>
        </div>
    </div>

    {{-- Features --}}
    <div class="features">
        <div class="features-inner">
            <h2>Why Chiaro?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feat-icon">🎯</div>
                    <h4>Skill-based matching</h4>
                    <p>Every job compared skill-by-skill. Real percentages you can verify.</p>
                </div>
                <div class="feature-card">
                    <div class="feat-icon">🔍</div>
                    <h4>Transparent gaps</h4>
                    <p>See exactly which skills you're missing. The shortest path to qualify.</p>
                </div>
                <div class="feature-card">
                    <div class="feat-icon">⭐</div>
                    <h4>Verified bench</h4>
                    <p>Recruiters see pre-matched candidates. Job seekers get found.</p>
                </div>
                <div class="feature-card">
                    <div class="feat-icon">📍</div>
                    <h4>Location-aware</h4>
                    <p>Find jobs near you. Remote stays global. No more irrelevant matches.</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        Chiaro · A 4th-semester project by <span style="color: #2A2422; font-weight: 500;">Areeha Fatima</span> &amp; <span style="color: #2A2422; font-weight: 500;">Saba Khalil</span> · UMT Sialkot
    </footer>
</body>
</html>