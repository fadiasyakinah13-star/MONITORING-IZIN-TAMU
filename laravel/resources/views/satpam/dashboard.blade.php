@extends('layouts.app')
@section('title', 'Dasbor Satpam')
@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <h3>Selamat datang, {{ auth()->user()->nama }}</h3>
            <p class="mb-0">Ringkasan kunjungan dan aktivitas pos satpam hari ini.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('satpam.tamu-baru') }}">＋ Tamu Baru</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            'aktif' => ['Tamu di dalam sekolah', 'Sedang berada di area sekolah'],
            'menunggu' => ['Menunggu izin', 'Dikirim ke guru piket'],
            'melewati' => ['Melewati batas waktu', 'Perlu diperiksa'],
            'hari_ini' => ['Kunjungan hari ini', 'Semua status'],
        ] as $key => [$label, $note])
            <div class="col-6 col-lg-3">
                <div class="card staff-stat-card">
                    <div class="card-body">
                        <div class="staff-stat-label">{{ $label }}</div>
                        <div class="staff-stat-value">{{ $ringkasan[$key] }}</div>
                        <div class="staff-stat-note">{{ $note }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between gap-2">
                    <strong>Tamu di dalam sekolah</strong>
                    <a href="{{ route('satpam.buku-tamu') }}" class="small">Buka buku tamu</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tamu</th>
                                <th>Tujuan</th>
                                <th>Zona</th>
                                <th>Masuk</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aktif as $k)
                                <tr class="{{ $k->izinAkses?->berlaku_sampai?->isPast() ? 'table-danger' : '' }}">
                                    <td>
                                        <strong>{{ $k->tamu->nama }}</strong>
                                        <small class="d-block text-secondary">{{ $k->no_kunjungan }}</small>
                                    </td>
                                    <td>{{ $k->tujuan_temui }}</td>
                                    <td>{{ $k->izinAkses?->zonaAkses?->nama_zona ?? '-' }}</td>
                                    <td>{{ $k->waktu_masuk?->format('H:i') ?? '-' }}</td>
                                    <td><x-status-badge :status="$k->status->value"/></td>
                                </tr>
                            @empty
                                <tr><td colspan="5"><div class="staff-empty">Belum ada tamu yang sedang berada di sekolah.</div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Menunggu keputusan guru piket</strong>
                    <span class="badge text-bg-primary">{{ $ringkasan['menunggu'] }}</span>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($menunggu as $k)
                        <div class="list-group-item px-3 py-3">
                            <div class="d-flex justify-content-between gap-2">
                                <strong class="small">{{ $k->tamu->nama }}</strong>
                                <small class="text-secondary">{{ $k->waktu_daftar?->diffForHumans() }}</small>
                            </div>
                            <div class="small text-secondary mt-1">{{ $k->keperluan->nama_keperluan }} · {{ $k->tujuan_temui }}</div>
                            <small class="text-secondary">{{ $k->no_kunjungan }}</small>
                        </div>
                    @empty
                        <div class="staff-empty">Tidak ada permintaan izin yang menunggu.</div>
                    @endforelse
                </div>
                <div class="card-body pt-3">
                    <a href="{{ route('satpam.penjemputan') }}" class="btn btn-outline-primary w-100">Catat penjemputan siswa</a>
                </div>
            </section>
        </div>
    </div>
@endsection
