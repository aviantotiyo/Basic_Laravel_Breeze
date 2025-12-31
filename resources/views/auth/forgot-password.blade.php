<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

    <h2>Lupa Password</h2>

    <p>
        Masukkan email akun Anda. Kami akan mengirimkan link
        untuk mengatur ulang password.
    </p>

    {{-- Status sukses --}}
    @if (session('status'))
    <p style="color:green;">
        {{ session('status') }}
    </p>
    @endif

    {{-- Error --}}
    @if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <label>Email</label><br>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus>
        </div>

        <br>

        <button type="submit">
            Kirim Link Reset Password
        </button>
    </form>

    <hr>

    <p>
        <a href="{{ route('login') }}">Kembali ke Login</a>
    </p>

</body>

</html>