<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>

    <h2>Dashboard User</h2>

    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong></p>
    <p>Email: {{ auth()->user()->email }}</p>

    @if (! auth()->user()->hasVerifiedEmail())
    <p style="color:red;">
        Email Anda belum terverifikasi.
    </p>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>

</html>