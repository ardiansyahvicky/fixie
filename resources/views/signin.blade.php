<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — Fixie Bikers</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
</head>
<body>
    <main>
        <div class="signup-wrap">
            <div class="logo">
                <img src="{{ asset('images/fixie-logo.png') }}" alt="Fixie logo" onerror="this.style.display='none'">
            </div>

            <h1 class="title">Sign In</h1>

            <form id="signinForm" class="signup-form" action="{{ url('/signin') }}" method="POST">
                @csrf

                <div class="field">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="field password-field">
                    <input id="signin_password" type="password" name="password" placeholder="Password" required>
                    <button type="button" class="toggle" data-target="#signin_password" aria-label="Toggle password visibility">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                <p class="meta">Don't have an account? <a href="{{ url('/signup') }}">Sign up</a></p>

                <div class="submit-wrap">
                    <button type="submit" class="btn-submit">Sign In</button>
                </div>
            </form>
            @if(session('error'))
                <div style="color:#ef4444;margin-top:10px">{{ session('error') }}</div>
            @endif
        </div>
    </main>

    <script src="{{ asset('js/signup.js') }}" defer></script>
</body>
</html>
