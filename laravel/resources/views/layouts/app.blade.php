<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('monitoring.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light"><nav class="navbar navbar-dark bg-primary"><div class="container-fluid"><span class="navbar-brand">Monitoring Izin & Kunjungan</span><div class="d-flex align-items-center text-white"><span class="me-3">🔔 {{ auth()->user()->unreadNotifications->count() }}</span><span class="me-3">{{ auth()->user()->nama }}</span><form action="{{ route('logout') }}" method="post">@csrf<button class="btn btn-outline-light btn-sm">Keluar</button></form></div></div></nav>
<div class="container-fluid"><div class="row"><aside class="col-md-2 bg-white border-end min-vh-100 p-3"><div class="nav flex-column nav-pills">
@if(auth()->user()->isSatpam())
<a class="nav-link" href="{{ route('satpam.dashboard') }}">Dasbor</a><a class="nav-link" href="{{ route('satpam.tamu-baru') }}">Tamu Baru</a><a class="nav-link" href="{{ route('satpam.buku-tamu') }}">Buku Tamu</a><a class="nav-link" href="{{ route('satpam.penjemputan') }}">Penjemputan</a>
@else
<a class="nav-link" href="{{ route('guru-piket.dashboard') }}">Dasbor</a><a class="nav-link" href="{{ route('guru-piket.izin.index') }}">Permintaan Izin</a><a class="nav-link" href="{{ route('guru-piket.data-master') }}">Data Master</a><a class="nav-link" href="{{ route('guru-piket.laporan') }}">Laporan</a>
@endif
</div></aside><main class="col-md-10 p-4">@yield('content')</main></div></div></body></html>
