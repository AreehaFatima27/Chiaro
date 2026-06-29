<!DOCTYPE html>
<html>
<head>
    <title>Upgrade to Premium — Chiaro</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; margin: 0; line-height: 1.6; }
        .nav { background: #fff; border-bottom: 1px solid #D9D3CB; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav a { color: #2A2422; text-decoration: none; margin-left: 1.5rem; }
        .nav-brand { font-weight: 600; color: #B85042; font-size: 1.2rem; }
        .logout-btn { background: none; border: 1px solid #D9D3CB; padding: 0.4rem 1rem; border-radius: 6px; cursor: pointer; font-family: inherit; color: #2A2422; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 2rem; }

        .header { text-align: center; padding: 2rem 0; }
        .header-badge { display: inline-block; background: #FAEEDA; color: #B85042; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; margin-bottom: 1rem; }
        h1 { font-size: 2.2rem; margin: 0.5rem 0; }
        .subtitle { color: #5C544F; max-width: 500px; margin: 0 auto; }
        .alert { background: #DCEEDB; color: #2D5B2C; padding: 0.8rem 1.2rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; text-align: center; }

        .pricing-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin: 2rem 0; }
        .pricing-card { background: #fff; border: 1px solid #D9D3CB; border-radius: 16px; padding: 2rem; display: flex; flex-direction: column; }
        .pricing-card.featured { border-color: #B85042; border-width: 2px; position: relative; }
        .featured-tag { position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #B85042; color: #fff; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .plan-name { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.4rem; }
        .plan-price { font-size: 2rem; font-weight: 700; color: #B85042; line-height: 1; margin-bottom: 0.5rem; }
        .plan-price .period { font-size: 0.9rem; font-weight: 400; color: #5C544F; }
        .plan-desc { color: #5C544F; font-size: 0.9rem; margin-bottom: 1.5rem; }
        .feature-list { list-style: none; padding: 0; margin: 0 0 1.5rem; flex: 1; }
        .feature-list li { padding: 0.4rem 0; font-size: 0.9rem; }
        .feature-yes::before { content: "✓"; color: #2D5B2C; margin-right: 0.5rem; font-weight: 700; }
        .feature-no::before { content: "✗"; color: #A04545; margin-right: 0.5rem; font-weight: 700; }
        .feature-no { color: #999; }
        .plan-btn { display: block; padding: 0.8rem; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 500; cursor: pointer; border: none; font-family: inherit; font-size: 0.95rem; }
        .btn-primary { background: #B85042; color: #fff; }
        .btn-primary:hover { background: #A04535; }
        .btn-disabled { background: #F3EEE6; color: #5C544F; cursor: not-allowed; }
        .btn-outline { background: #fff; color: #B85042; border: 1px solid #B85042; }

        .why-section { padding: 2rem 0; }
        .why-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 1.5rem; }
        .why-card { text-align: center; padding: 1rem; }
        .why-icon { font-size: 2rem; margin-bottom: 0.5rem; }
        .why-title { font-weight: 600; margin-bottom: 0.3rem; }
        .why-desc { color: #5C544F; font-size: 0.85rem; }

        @media (max-width: 768px) {
            .pricing-grid, .why-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <span class="nav-brand">Chiaro</span>
        <div>
            <a href="/dashboard">Dashboard</a>
            <a href="/skills">My Skills</a>
            <a href="{{ route('profile') }}">My Profile</a>
            <a href="{{ route('applications.mine') }}">My Applications</a>
            <a href="{{ route('upgrade') }}">Upgrade</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))<div class="alert">{{ session('success') }}</div>@endif

        <div class="header">
            <div class="header-badge">⭐ PREMIUM MEMBERSHIP</div>
            <h1>Unlock your full potential</h1>
            <p class="subtitle">Get found by recruiters before you even apply. Get priority placement on the Verified Bench.</p>
        </div>

        <div class="pricing-grid">

            {{-- Free plan --}}
            <div class="pricing-card">
                <div class="plan-name">Free</div>
                <div class="plan-price">PKR 0 <span class="period">/ month</span></div>
                <p class="plan-desc">Everything you need to start your job search.</p>
                <ul class="feature-list">
                    <li class="feature-yes">Browse all jobs</li>
                    <li class="feature-yes">See match percentages</li>
                    <li class="feature-yes">Add unlimited skills</li>
                    <li class="feature-yes">Apply to any job</li>
                    <li class="feature-yes">Build a full profile</li>
                    <li class="feature-no">Verified Bench placement</li>
                    <li class="feature-no">Be discovered by recruiters</li>
                </ul>
                @if (!$user->is_premium)
                    <button class="plan-btn btn-disabled" disabled>Current plan</button>
                @else
                    <form method="POST" action="{{ route('upgrade.cancel') }}" onsubmit="return confirm('Cancel Premium? You will no longer appear on the recruiter bench.');">
                        @csrf
                        <button type="submit" class="plan-btn btn-outline">Downgrade to Free</button>
                    </form>
                @endif
            </div>

            {{-- Premium plan --}}
            <div class="pricing-card featured">
                <div class="featured-tag">RECOMMENDED</div>
                <div class="plan-name">Premium ⭐</div>
                <div class="plan-price">PKR 999 <span class="period">/ month</span></div>
                <p class="plan-desc">For serious job seekers who want recruiters to find them.</p>
                <ul class="feature-list">
                    <li class="feature-yes">Everything in Free</li>
                    <li class="feature-yes"><strong>Verified Bench placement</strong></li>
                    <li class="feature-yes"><strong>Recruiters can discover you</strong></li>
                    <li class="feature-yes">Priority in match rankings</li>
                    <li class="feature-yes">Premium badge on profile</li>
                    <li class="feature-yes">Cancel anytime</li>
                </ul>
                @if ($user->is_premium)
                    <button class="plan-btn btn-disabled" disabled>You're Premium ⭐</button>
                @else
                    <form method="POST" action="{{ route('upgrade.activate') }}">
                        @csrf
                        <button type="submit" class="plan-btn btn-primary">Upgrade now — PKR 999/mo</button>
                    </form>
                @endif
            </div>

        </div>

        <div class="why-section">
            <h2 style="text-align: center;">Why go Premium?</h2>
            <div class="why-grid">
                <div class="why-card">
                    <div class="why-icon">⭐</div>
                    <div class="why-title">Get on the bench</div>
                    <div class="why-desc">Recruiters search the verified bench when they post a job. Premium gets you there.</div>
                </div>
                <div class="why-card">
                    <div class="why-icon">🎯</div>
                    <div class="why-title">Be discovered</div>
                    <div class="why-desc">Premium users surface on bench searches automatically. No more cold applying.</div>
                </div>
                <div class="why-card">
                    <div class="why-icon">✅</div>
                    <div class="why-title">Show you're serious</div>
                    <div class="why-desc">Premium badge signals to recruiters that you're committed to your career.</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>