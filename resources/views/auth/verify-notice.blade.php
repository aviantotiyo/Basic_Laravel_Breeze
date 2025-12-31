<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
</head>

<body>

    <h2>Verifikasi Email Diperlukan</h2>

    <p>
        Silakan cek inbox atau folder spam, lalu klik link verifikasi
        sebelum melanjutkan.
    </p>

    @if (session('status') === 'verification-link-sent')
    <p style="color:green;">
        Link verifikasi baru telah dikirim.
    </p>
    @endif


</body>

</html>