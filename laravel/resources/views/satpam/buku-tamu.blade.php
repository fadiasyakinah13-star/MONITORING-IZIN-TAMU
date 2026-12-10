@extends('layouts.app')
@section('title', 'Buku Tamu Digital')
@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <h3>Buku Tamu Digital</h3>
            <p class="mb-0">Kelola check-in dan check-out kunjungan hari ini.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('satpam.tamu-baru') }}">＋ Tamu Baru</a>
    </div>

    <section class="card">
        <div class="card-header">
            <form method="get" action="{{ route('satpam.buku-tamu') }}" class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <strong>Daftar kunjungan hari ini</strong>
                <div class="d-flex gap-2">
                    <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nama, NIK, atau kode booking" aria-label="Cari kunjungan">
                    <button class="btn btn-outline-primary" type="submit">Cari</button>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tamu</th>
                        <th>Keperluan · Tujuan</th>
                        <th>Zona</th>
                        <th>Status</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kunjungan as $k)
                        <tr>
                            <td><span class="font-monospace small">{{ $k->no_kunjungan }}</span><small class="d-block text-secondary">{{ $k->jenis }}</small></td>
                            <td>
                                <strong>{{ $k->tamu->nama }}</strong>
                                <small class="d-block text-secondary">{{ substr($k->tamu->nik, 0, 4) . '********' . substr($k->tamu->nik, -4) }}</small>
                            </td>
                            <td>{{ $k->keperluan->nama_keperluan }}<small class="d-block text-secondary">{{ $k->tujuan_temui }}</small></td>
                            <td>{{ $k->izinAkses?->zonaAkses?->nama_zona ?? '—' }}</td>
                            <td><x-status-badge :status="$k->status->value"/></td>
                            <td>{{ $k->waktu_masuk?->format('H:i') ?? '—' }}</td>
                            <td>{{ $k->waktu_keluar?->format('H:i') ?? '—' }}</td>
                            <td class="text-nowrap">
                                @if($k->status->value === 'disetujui')
                                    <form method="post" action="{{ route('satpam.check-in', $k) }}">
                                        @csrf
                                        <button class="btn btn-primary btn-sm" type="submit">Check-in</button>
                                    </form>
                                @elseif($k->status->value === 'aktif')
                                    <form method="post" action="{{ route('satpam.check-out', $k) }}">
                                        @csrf
                                        <button class="btn btn-outline-primary btn-sm" type="submit">Check-out</button>
                                    </form>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="staff-empty">Tidak ada kunjungan yang cocok untuk hari ini.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body pt-2">{{ $kunjungan->links() }}</div>
    </section>
    <p class="small text-secondary mt-3 mb-0">Check-in hanya tersedia setelah guru piket menyetujui kunjungan.</p>
@endsection
