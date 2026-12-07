@extends('layouts.guest')
@section('title', 'Cek Status')

@section('content')
    <section class="public-page-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4 p-md-5">
                        <span class="section-kicker">STATUS KUNJUNGAN</span>
                        <h1 class="h3 mt-2 mb-2">Cek status kunjungan</h1>
                        <p class="text-secondary mb-4">Masukkan kode booking dan empat digit terakhir NIK.</p>
                        <form method="post">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label" for="no_kunjungan">Kode booking</label>
                                    <input id="no_kunjungan" name="no_kunjungan" class="form-control" placeholder="Contoh: KJ-..." required>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label" for="nik">4 digit terakhir NIK</label>
                                    <input id="nik" name="nik" class="form-control" maxlength="4" inputmode="numeric" placeholder="••••" required>
                                </div>
                            </div>
                            <button class="btn btn-primary mt-3">Cari status <span aria-hidden="true">→</span></button>
                        </form>

                        @if($errors->any())
                            <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>
                        @endif

                        @if($kunjungan)
                            <hr class="my-4">
                            <p><b>Nama:</b> {{ $kunjungan->tamu->nama }}</p>
                            <p><b>Status:</b> <x-status-badge :status="$kunjungan->status->value"/></p>
                            @if($kunjungan->izinAkses)
                                <p><b>Zona:</b> {{ $kunjungan->izinAkses->zonaAkses?->nama_zona ?? '-' }}</p>
                                <p><b>Berlaku sampai:</b> {{ $kunjungan->izinAkses->berlaku_sampai?->format('d/m/Y H:i') ?? '-' }}</p>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
