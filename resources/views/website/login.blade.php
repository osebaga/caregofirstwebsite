<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>CAREGOFIRST LIMITED Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body class="login">
    <form method="POST" action="{{ route('admin.login.submit') }}" class="login-card">@csrf<h2>CAREGOFIRST LIMITED
            <small>MEDICAL & HEALTHCARE SUPPLIES</small></h2>
        <p>Administrator sign in</p>
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <label>Email<input type="email" name="email" value="{{ old('email') }}"
                required></label><label>Password<input type="password" name="password" required></label><button>Sign
            in</button><a href="{{ route('home') }}">← Back to website</a>
    </form>
</body>

</html>
