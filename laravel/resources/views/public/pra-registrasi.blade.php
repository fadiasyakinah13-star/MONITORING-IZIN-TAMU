@extends('layouts.guest')
@section('title', 'Pra-registrasi')

@section('content')
    <section class="public-page-wrap">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <span class="section-kicker">KUNJUNGAN SEKOLAH</span>
                <h1 class="h3 mt-2 mb-2">Pra-registrasi kunjungan</h1>
                <p class="text-secondary mb-4">Lengkapi informasi berikut untuk mengajukan kunjungan.</p>
                <form method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="nik">NIK (16 digit)</label>
                            <input id="nik" name="nik" class="form-control" maxlength="16" pattern="[0-9]{16}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="nama">Nama</label>
                            <input id="nama" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="no_hp">No. HP</label>
                            <input id="no_hp" name="no_hp" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="instansi">Instansi</label>
                            <input id="instansi" name="instansi" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tanggal_kunjungan">Tanggal kunjungan</label>
                            <input id="tanggal_kunjungan" type="date" name="tanggal_kunjungan" class="form-control" min="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="id_keperluan">Keperluan</label>
                            <select id="id_keperluan" name="id_keperluan" class="form-select" required>
                                <option value="">Pilih keperluan</option>
                                @foreach($keperluan as $k)
                                    <option value="{{ $k->id_keperluan }}">{{ $k->nama_keperluan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="tujuan_temui">Tujuan bertemu</label>
                            <input id="tujuan_temui" name="tujuan_temui" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4">Kirim pra-registrasi <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </div>
    </section>
@endsection
