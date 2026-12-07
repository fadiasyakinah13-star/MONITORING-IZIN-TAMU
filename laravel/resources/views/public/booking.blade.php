@extends('layouts.guest')
@section('title', 'Kode Booking')

@section('content')
    <section class="public-page-wrap">
        <div class="card text-center">
            <div class="card-body p-4 p-md-5">
                <span class="section-kicker">PRA-REGISTRASI BERHASIL</span>
                <h1 class="h3 mt-2">Simpan kode kunjungan Anda</h1>
                <div class="display-6 text-primary fw-bold my-4">{{ $kunjungan->no_kunjungan }}</div>
                <p class="text-secondary">Gunakan kode ini bersama empat digit terakhir NIK untuk mengecek status.</p>
                <a class="btn btn-primary mt-2" href="{{ route('cek-status') }}">Cek status kunjungan <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
@endsection
