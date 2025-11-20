<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up — {{ config('app.name', 'Fixie Bikers') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
</head>
<body>
    <main>
        <div class="signup-wrap">
            <div class="logo">
                <img src="{{ asset('images/fixie-logo.png') }}" alt="Fixie logo" onerror="this.style.display='none'">
            </div>

            <h1 class="title">Sign Up</h1>

            <form id="signupForm" class="signup-form" action="{{ url('/signup') }}" method="POST">
                @csrf

                @if($errors->any())
                    <div class="errors" style="color:#b91c1c;font-size:13px;margin-bottom:10px">
                        <ul style="margin:0;padding-left:18px">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                        </ul>
                    </div>
                @endif

                <div class="field">
                    <input type="text" name="name" placeholder="Username" value="{{ old('name') }}" required>
                </div>

                <div class="field">
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                <div class="field password-field">
                    <input id="password" type="password" name="password" placeholder="Password" required>
                    <button type="button" class="toggle" data-target="#password" aria-label="Toggle password visibility">
                        <!-- eye icon -->
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                <div class="field password-field">
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                    <button type="button" class="toggle" data-target="#password_confirmation" aria-label="Toggle password visibility">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z" stroke="#111" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                <p class="meta">Already have account? <a href="{{ url('/welcome') }}">Sign in</a></p>

                <div class="submit-wrap">
                    <button type="submit" class="btn-submit">Sign Up</button>
                </div>
            </form>
        </div>
    </main>

    <script src="{{ asset('js/signup.js') }}" defer></script>
</body>
</html>
