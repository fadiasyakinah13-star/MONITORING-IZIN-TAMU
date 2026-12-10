<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Monitoring Kunjungan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('monitoring.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="staff-body">
    @php($isSatpam = auth()->user()->isSatpam())
    <div class="staff-layout">
        <aside class="staff-sidebar">
            <a class="staff-brand" href="{{ $isSatpam ? route('satpam.dashboard') : route('guru-piket.dashboard') }}">
                <span class="staff-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 3 19 6v5c0 4.7-2.9 8.1-7 10-4.1-1.9-7-5.3-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="staff-brand-copy">
                    <strong>Monitoring Kunjungan</strong>
                    <small>{{ $isSatpam ? 'Dasbor Satpam' : 'Dasbor Guru Piket' }}</small>
                </span>
            </a>

            <div class="staff-nav-label">Menu utama</div>
            <nav class="staff-nav" aria-label="Navigasi utama">
                @if($isSatpam)
                    <a class="staff-nav-link {{ request()->routeIs('satpam.dashboard') ? 'active' : '' }}" href="{{ route('satpam.dashboard') }}" @if(request()->routeIs('satpam.dashboard')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">▦</span> Dasbor
                    </a>
                    <a class="staff-nav-link {{ request()->routeIs('satpam.tamu-baru') ? 'active' : '' }}" href="{{ route('satpam.tamu-baru') }}" @if(request()->routeIs('satpam.tamu-baru')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">＋</span> Tamu Baru
                    </a>
                    <a class="staff-nav-link {{ request()->routeIs('satpam.buku-tamu') ? 'active' : '' }}" href="{{ route('satpam.buku-tamu') }}" @if(request()->routeIs('satpam.buku-tamu')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">▤</span> Buku Tamu Digital
                    </a>
                    <a class="staff-nav-link {{ request()->routeIs('satpam.penjemputan') ? 'active' : '' }}" href="{{ route('satpam.penjemputan') }}" @if(request()->routeIs('satpam.penjemputan')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">♧</span> Penjemputan Siswa
                    </a>
                @else
                    <a class="staff-nav-link {{ request()->routeIs('guru-piket.dashboard') ? 'active' : '' }}" href="{{ route('guru-piket.dashboard') }}" @if(request()->routeIs('guru-piket.dashboard')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">▦</span> Dasbor
                    </a>
                    <a class="staff-nav-link {{ request()->routeIs('guru-piket.izin.*') ? 'active' : '' }}" href="{{ route('guru-piket.izin.index') }}" @if(request()->routeIs('guru-piket.izin.*')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">♢</span> Permintaan Izin
                    </a>
                    <a class="staff-nav-link {{ request()->routeIs('guru-piket.data-master') ? 'active' : '' }}" href="{{ route('guru-piket.data-master') }}" @if(request()->routeIs('guru-piket.data-master')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">▣</span> Data Master
                    </a>
                    <a class="staff-nav-link {{ request()->routeIs('guru-piket.laporan*') ? 'active' : '' }}" href="{{ route('guru-piket.laporan') }}" @if(request()->routeIs('guru-piket.laporan*')) aria-current="page" @endif>
                        <span class="staff-nav-icon" aria-hidden="true">▧</span> Laporan
                    </a>
                @endif
            </nav>

            <div class="staff-sidebar-footer">
                <div class="staff-profile">
                    <span class="staff-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span>
                    <span class="staff-profile-copy">
                        <strong>{{ auth()->user()->nama }}</strong>
                        <small>{{ $isSatpam ? 'Satpam' : 'Guru Piket' }}</small>
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button class="staff-logout" type="submit"><span aria-hidden="true">↪</span> Keluar</button>
                </form>
            </div>
        </aside>

        <div class="staff-workspace">
            <header class="staff-topbar">
                <div class="staff-date">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
                <div class="staff-topbar-account">
                    <span class="staff-notification" aria-label="{{ auth()->user()->unreadNotifications->count() }} notifikasi belum dibaca">
                        <span aria-hidden="true">♧</span>
                        @if(auth()->user()->unreadNotifications->count())
                            <span class="staff-notification-count">{{ auth()->user()->unreadNotifications->count() }}</span>
                        @endif
                    </span>
                    <span class="staff-topbar-name">{{ auth()->user()->nama }}</span>
                </div>
            </header>

            <main class="staff-main">
                @if(session('success'))
                    <div class="alert alert-success staff-flash" role="status">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger staff-flash" role="alert">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
