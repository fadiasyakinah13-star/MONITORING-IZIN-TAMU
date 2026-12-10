@extends('layouts.guest')
@section('title', 'Cek Status Kunjungan')
@section('content')
    <section class="public-page-wrap">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card mb-4">
                    <div class="card-body p-4 p-md-5">
                        <span class="section-kicker">STATUS KUNJUNGAN</span>
                        <h1 class="h3 mt-2 mb-2">Cek status kunjungan</h1>
                        <p class="text-secondary mb-4">Masukkan kode booking dan empat digit terakhir NIK.</p>
                        <form method="post" action="{{ route('cek-status') }}">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label" for="no_kunjungan">Kode booking</label>
                                    <input id="no_kunjungan" name="no_kunjungan" value="{{ old('no_kunjungan') }}" class="form-control" placeholder="Contoh: TM-20261210-001" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="nik">4 digit terakhir NIK</label>
                                    <input id="nik" name="nik" value="{{ old('nik') }}" class="form-control" maxlength="4" inputmode="numeric" pattern="[0-9]{4}" placeholder="Contoh: 4420" required>
                                </div>
                                <div class="col-md-3"><button class="btn btn-primary w-100" type="submit">Cek status</button></div>
                            </div>
                        </form>

                        @if($errors->any())
                            <div class="alert alert-danger mt-3 mb-0" role="alert">{{ $errors->first() }}</div>
                        @endif
                    </div>
                </div>

                @if($kunjungan)
                    @php
                        $status = $kunjungan->status->value;
                        $izinDiterima = in_array($status, ['disetujui', 'aktif', 'selesai'], true);
                        $isRejected = $status === 'ditolak';
                        $isApproved = $status === 'disetujui';
                        $isActive = $status === 'aktif';
                        $isFinished = $status === 'selesai';
                    @endphp
                    <section class="card">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="font-monospace small text-secondary">{{ $kunjungan->no_kunjungan }}</div>
                                    <h2 class="h4 mt-2 mb-1">{{ $kunjungan->tamu->nama }}</h2>
                                    <p class="mb-0 text-secondary">{{ $kunjungan->keperluan->nama_keperluan }} · {{ $kunjungan->tujuan_temui }} · {{ $kunjungan->tanggal_kunjungan?->format('d/m/Y') }}</p>
                                </div>
                                <x-status-badge :status="$status"/>
                            </div>

                            <div class="visit-timeline">
                                <div class="visit-timeline-step is-complete">
                                    <span class="visit-timeline-dot" aria-hidden="true">✓</span>
                                    <span class="visit-timeline-copy">
                                        <strong>Pendaftaran diterima</strong>
                                        <small>{{ $kunjungan->waktu_daftar?->format('d/m/Y, H:i') ?? 'Data pendaftaran tercatat' }}</small>
                                    </span>
                                </div>
                                <div class="visit-timeline-step {{ $izinDiterima || $isRejected ? 'is-complete' : ($status === 'menunggu_izin' ? 'is-current' : '') }}">
                                    <span class="visit-timeline-dot" aria-hidden="true">{{ $izinDiterima || $isRejected ? ($isRejected ? '!' : '✓') : '2' }}</span>
                                    <span class="visit-timeline-copy">
                                        <strong>{{ $isRejected ? 'Permintaan ditolak' : 'Keputusan guru piket' }}</strong>
                                        <small>
                                            @if($isRejected)
                                                {{ $kunjungan->izinAkses?->alasan ?? 'Kunjungan tidak dapat disetujui.' }}
                                            @elseif($izinDiterima)
                                                {{ $kunjungan->izinAkses?->zonaAkses?->nama_zona ?? 'Izin kunjungan disetujui' }}
                                                @if($kunjungan->izinAkses?->berlaku_sampai)
                                                    · Berlaku sampai {{ $kunjungan->izinAkses->berlaku_sampai->format('H:i') }}
                                                @endif
                                            @else
                                                Menunggu keputusan
                                            @endif
                                        </small>
                                    </span>
                                </div>
                                <div class="visit-timeline-step {{ $kunjungan->waktu_masuk ? 'is-complete' : ($isApproved ? 'is-current' : '') }}">
                                    <span class="visit-timeline-dot" aria-hidden="true">{{ $kunjungan->waktu_masuk ? '✓' : '3' }}</span>
                                    <span class="visit-timeline-copy">
                                        <strong>Check-in di pos satpam</strong>
                                        <small>{{ $kunjungan->waktu_masuk?->format('d/m/Y, H:i') ?? ($isApproved ? 'Tunjukkan kode booking dan KTP saat tiba' : 'Check-in tersedia setelah kunjungan disetujui') }}</small>
                                    </span>
                                </div>
                                <div class="visit-timeline-step {{ $kunjungan->waktu_keluar ? 'is-complete' : ($isActive ? 'is-current' : '') }}">
                                    <span class="visit-timeline-dot" aria-hidden="true">{{ $kunjungan->waktu_keluar ? '✓' : '4' }}</span>
                                    <span class="visit-timeline-copy">
                                        <strong>Check-out</strong>
                                        <small>{{ $kunjungan->waktu_keluar?->format('d/m/Y, H:i') ?? ($isActive ? 'Lapor ke satpam sebelum meninggalkan sekolah' : ($isFinished ? 'Kunjungan selesai' : 'Lapor ke satpam sebelum meninggalkan sekolah')) }}</small>
                                    </span>
                                </div>
                            </div>

                            @if($kunjungan->status->value === 'disetujui' || $kunjungan->status->value === 'aktif')
                                <div class="visit-expiry-note">
                                    Izin hanya berlaku pada tanggal kunjungan. Jika tidak datang pada hari itu, status kunjungan akan kedaluwarsa dan Anda perlu mendaftar ulang.
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </section>
@endsection
