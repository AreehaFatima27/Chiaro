<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
        input { display: block; width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { padding: 10px 20px; cursor: pointer; }
        .error { color: red; font-size: 0.9em; }
        .password-wrap { position: relative; }
        .password-wrap input { padding-right: 70px; }
        .toggle-pw {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #555;
            cursor: pointer;
            font-size: 0.85em;
            padding: 4px 8px;
        }
    </style>
</head>
<body>
    <h2>Create Account</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" name="full_name" placeholder="Full name" value="{{ old('full_name') }}" required>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>

        <div class="password-wrap">
            <input type="password" name="password" id="reg-password" placeholder="Password" required>
            <button type="button" class="toggle-pw" onclick="togglePw('reg-password', this)">Show</button>
        </div>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="{{ route('login') }}">Sign in</a></p>

    <script>
        function togglePw(id, btn) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Hide';
            } else {
                input.type = 'password';
                btn.textContent = 'Show';
            }
        }
    </script>
</body>
</html>