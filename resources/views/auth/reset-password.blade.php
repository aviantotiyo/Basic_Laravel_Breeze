<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

    <h2>Reset Password</h2>

    @if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label>Email</label><br>
            <input
                type="email"
                name="email"
                value="{{ old('email', $email) }}"
                required>
        </div>

        <div>
            <label>Password Baru</label><br>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Konfirmasi Password</label><br>
            <input type="password" name="password_confirmation" required>
        </div>

        <br>

        <button type="submit">
            Reset Password
        </button>
    </form>

    <hr>

    <p>
        <a href="{{ route('login') }}">Kembali ke Login</a>
    </p>

</body>

</html>