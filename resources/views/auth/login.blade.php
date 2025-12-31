<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

    <h2>Login</h2>

    {{-- Error message --}}
    @if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    {{-- Status message (misal: reset password berhasil) --}}
    @if (session('status'))
    <p style="color:green;">
        {{ session('status') }}
    </p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>
                <input type="checkbox" name="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit">Login</button>
    </form>

    <hr>

    <p>
        <a href="{{ route('password.request') }}">Lupa password?</a>
    </p>

    <p>
        Belum punya akun?
        <a href="{{ route('registrasi') }}">Daftar</a>
    </p>

</body>

</html>