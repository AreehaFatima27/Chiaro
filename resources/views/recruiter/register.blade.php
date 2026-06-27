<!DOCTYPE html>
<html>
<head>
    <title>Recruiter Sign Up — Chiaro</title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #FBF7F2; color: #2A2422; max-width: 460px; margin: 50px auto; padding: 20px; line-height: 1.6; }
        h2 { color: #B85042; }
        .info-box { background: #FAEEDA; border-left: 4px solid #C97B3F; color: #7A4E1F; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; }
        input { display: block; width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #D9D3CB; border-radius: 6px; font-family: inherit; }
        button { padding: 10px 20px; cursor: pointer; background: #B85042; color: #fff; border: none; border-radius: 6px; font-weight: 500; }
        button:hover { background: #A04535; }
        .error { color: #A04545; font-size: 0.9em; }
        .password-wrap { position: relative; }
        .password-wrap input { padding-right: 70px; }
        .toggle-pw { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #555; cursor: pointer; font-size: 0.85em; padding: 4px 8px; }
        a { color: #B85042; }
    </style>
</head>
<body>
    <h2>Become a recruiter</h2>

    <div class="info-box">
        Your account will be reviewed by our admin team before activation. You'll be notified once approved.
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('recruiter.register') }}">
        @csrf
        <input type="text" name="full_name" placeholder="Your full name" value="{{ old('full_name') }}" required>
        <input type="text" name="company_name" placeholder="Company name" value="{{ old('company_name') }}" required>
        <input type="email" name="email" placeholder="Work email" value="{{ old('email') }}" required>
        <div class="password-wrap">
            <input type="password" name="password" id="rec-password" placeholder="Password" required>
            <button type="button" class="toggle-pw" onclick="togglePw('rec-password', this)">Show</button>
        </div>
        <button type="submit">Submit for approval</button>
    </form>

    <p>Looking for a job instead? <a href="{{ route('register') }}">Sign up as jobseeker</a></p>
    <p>Already have an account? <a href="{{ route('login') }}">Sign in</a></p>

    <script>
        function togglePw(id, btn) {
            const i = document.getElementById(id);
            if (i.type === 'password') { i.type = 'text'; btn.textContent = 'Hide'; }
            else { i.type = 'password'; btn.textContent = 'Show'; }
        }
    </script>
</body>
</html>