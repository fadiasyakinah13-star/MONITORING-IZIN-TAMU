@extends('layouts.app')
@section('title', 'Laporan Kunjungan')
@section('content')
    @php
        $totalKunjungan = $kunjungan->count();
        $ditolakCount = $kunjungan->filter(fn($item) => $item->status->value === 'ditolak')->count();
        $statusCounts = $kunjungan->countBy(fn($item) => $item->status->value);
        $keperluanGroups = $kunjungan->groupBy(fn($item) => $item->keperluan->nama_keperluan);
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h3>Laporan kunjungan</h3>
            <p class="mb-0">Periode {{ $start->format('d/m/Y') }} – {{ $end->format('d/m/Y') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-danger" href="{{ route('guru-piket.laporan.pdf', request()->query()) }}">Ekspor PDF</a>
            <a class="btn btn-outline-success" href="{{ route('guru-piket.laporan.excel', request()->query()) }}">Ekspor Excel</a>
        </div>
    </div>

    <form method="get" action="{{ route('guru-piket.laporan') }}" class="card mb-4">
        <div class="card-body row g-3 align-items-end">
            <div class="col-lg-3 col-md-4">
                <label class="form-label" for="report-period">Periode</label>
                <select id="report-period" name="periode" class="form-select">
                    <option value="harian" @selected($periode === 'harian')>Harian</option>
                    <option value="mingguan" @selected($periode === 'mingguan')>Mingguan</option>
                    <option value="bulanan" @selected($periode === 'bulanan')>Bulanan</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-4"><label class="form-label" for="report-from">Dari</label><input id="report-from" type="date" name="dari" value="{{ $start->toDateString() }}" class="form-control"></div>
            <div class="col-lg-3 col-md-4"><label class="form-label" for="report-to">Sampai</label><input id="report-to" type="date" name="sampai" value="{{ $end->toDateString() }}" class="form-control"></div>
            <div class="col-lg-3"><button class="btn btn-primary w-100" type="submit">Terapkan filter</button></div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card staff-stat-card"><div class="card-body"><div class="staff-stat-label">Total kunjungan</div><div class="staff-stat-value">{{ $totalKunjungan }}</div><div class="staff-stat-note">Dalam periode ini</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card staff-stat-card"><div class="card-body"><div class="staff-stat-label">Rata-rata durasi</div><div class="staff-stat-value">{{ round($durasi ?? 0) }} <small class="fs-6">mnt</small></div><div class="staff-stat-note">Kunjungan yang selesai</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card staff-stat-card"><div class="card-body"><div class="staff-stat-label">Ditolak</div><div class="staff-stat-value text-danger">{{ $ditolakCount }}</div><div class="staff-stat-note">Permintaan tidak disetujui</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card staff-stat-card"><div class="card-body"><div class="staff-stat-label">Penjemputan dini</div><div class="staff-stat-value">{{ $penjemputan->count() }}</div><div class="staff-stat-note">Tercatat dalam periode</div></div></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8">
            <section class="card h-100">
                <div class="card-header"><strong>Rekap per keperluan</strong></div>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Keperluan</th><th>Kunjungan</th><th>Porsi</th><th>Rata-rata durasi</th></tr></thead>
                        <tbody>
                            @forelse($keperluanGroups as $namaKeperluan => $items)
                                @php
                                    $durasiKelompok = $items->filter(fn($item) => $item->waktu_masuk && $item->waktu_keluar)
                                        ->avg(fn($item) => $item->waktu_masuk->diffInMinutes($item->waktu_keluar));
                                @endphp
                                <tr>
                                    <td>{{ $namaKeperluan }}</td>
                                    <td>{{ $items->count() }}</td>
                                    <td>{{ $totalKunjungan ? round($items->count() / $totalKunjungan * 100) : 0 }}%</td>
                                    <td>{{ round($durasiKelompok ?? 0) }} mnt</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-secondary">Belum ada data untuk periode ini.</td></tr>
                            @endforelse
                        </tbody>
                        @if($totalKunjungan)
                            <tfoot><tr class="fw-semibold"><td>Total</td><td>{{ $totalKunjungan }}</td><td>100%</td><td>{{ round($durasi ?? 0) }} mnt</td></tr></tfoot>
                        @endif
                    </table>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="card h-100">
                <div class="card-header"><strong>Status kunjungan</strong></div>
                <div class="card-body">
                    @php
                        $statusLabels = [
                            'selesai' => 'Selesai',
                            'aktif' => 'Aktif',
                            'menunggu_izin' => 'Menunggu izin',
                            'ditolak' => 'Ditolak',
                            'kedaluwarsa' => 'Kedaluwarsa',
                            'disetujui' => 'Disetujui',
                        ];
                        $statusColors = [
                            'selesai' => '#64748b',
                            'aktif' => '#198754',
                            'menunggu_izin' => '#d18a00',
                            'ditolak' => '#dc3545',
                            'kedaluwarsa' => '#343a40',
                            'disetujui' => '#2164df',
                        ];
                    @endphp
                    <div class="report-status-bar mb-3" role="img" aria-label="Ringkasan status {{ $totalKunjungan }} kunjungan">
                        @foreach($statusLabels as $statusValue => $label)
                            @if($statusCounts->get($statusValue, 0) && $totalKunjungan)
                                <span style="width: {{ $statusCounts->get($statusValue) / $totalKunjungan * 100 }}%; background: {{ $statusColors[$statusValue] }}" title="{{ $label }}: {{ $statusCounts->get($statusValue) }}"></span>
                            @endif
                        @endforeach
                    </div>
                    <div class="d-grid gap-2">
                        @foreach($statusLabels as $statusValue => $label)
                            <div class="d-flex align-items-center justify-content-between small">
                                <span><i class="report-status-dot" style="background: {{ $statusColors[$statusValue] }}"></i>{{ $label }}</span>
                                <strong>{{ $statusCounts->get($statusValue, 0) }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>

    <section class="card mb-3">
        <div class="card-header"><strong>Daftar kunjungan</strong></div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Kode</th><th>Tamu</th><th>Keperluan</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($kunjungan as $k)
                        <tr><td class="font-monospace">{{ $k->no_kunjungan }}</td><td>{{ $k->tamu->nama }}</td><td>{{ $k->keperluan->nama_keperluan }}</td><td>{{ $k->tanggal_kunjungan?->format('d/m/Y') }}</td><td><x-status-badge :status="$k->status->value"/></td></tr>
                    @empty
                        <tr><td colspan="5" class="text-secondary">Belum ada kunjungan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><strong>Riwayat penjemputan siswa</strong></div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Siswa</th><th>Penjemput</th><th>Waktu</th><th>Alasan</th></tr></thead>
                <tbody>
                    @forelse($penjemputan as $p)
                        <tr><td>{{ $p->siswa->nama }}</td><td>{{ $p->penjemput->nama }}</td><td>{{ $p->waktu->format('d/m/Y H:i') }}</td><td>{{ $p->alasan }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-secondary">Belum ada penjemputan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
