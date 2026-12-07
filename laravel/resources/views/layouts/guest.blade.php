<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#0b347a">
    <title>@yield('title', 'Sistem Monitoring Kunjungan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('monitoring.css') }}" rel="stylesheet">
</head>
<body class="guest-body">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary site-header">
        <div class="container site-nav">
            <a class="navbar-brand fw-semibold" href="{{ route('landing') }}">Sistem Monitoring Kunjungan</a>
            <div class="site-links">
                <a href="{{ route('landing') }}">Beranda</a>
                <a href="{{ route('landing') }}#alur">Alur Kunjungan</a>
                <a href="{{ route('cek-status') }}">Cek Status</a>
            </div>
            <div class="site-actions">
                <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn-light btn-sm text-primary" href="{{ route('pra-registrasi') }}">Pra-registrasi <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </nav>
    <main class="guest-main">
        @yield('content')
    </main>
    <footer class="guest-footer">
        <div class="guest-footer-inner container">
            <span>© {{ date('Y') }} Sistem Monitoring Kunjungan</span>
            <a href="{{ route('login') }}">Masuk sebagai petugas <span aria-hidden="true">→</span></a>
        </div>
    </footer>
</body>
</html>
