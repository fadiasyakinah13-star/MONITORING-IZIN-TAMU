@extends('layouts.guest')
@section('title', 'Pra-registrasi Kunjungan')
@section('content')
    <section class="public-page-wrap">
        <div class="row justify-content-center">
            <div class="col-xl-9">
                <div class="card">
                    <div class="card-body p-4 p-md-5">
                        <span class="section-kicker">KUNJUNGAN SEKOLAH</span>
                        <h1 class="h3 mt-2 mb-2">Pra-registrasi kunjungan</h1>
                        <p class="text-secondary mb-4">Isi data sesuai identitas diri untuk mengajukan kunjungan ke sekolah.</p>

                        @if($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <strong>Data belum dapat dikirim.</strong>
                                <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <form method="post" action="{{ route('pra-registrasi') }}">
                            @csrf
                            <div class="mb-4">
                                <h2 class="h5 mb-3">Data pengunjung</h2>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="nik">NIK (16 digit sesuai KTP)</label>
                                        <input id="nik" name="nik" value="{{ old('nik') }}" class="form-control" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" placeholder="16 digit sesuai KTP" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="nama">Nama lengkap</label>
                                        <input id="nama" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Sesuai KTP" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="no_hp">No. HP / WhatsApp</label>
                                        <input id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="instansi">Instansi / hubungan</label>
                                        <input id="instansi" name="instansi" value="{{ old('instansi') }}" class="form-control" placeholder="Orang tua siswa, nama perusahaan, dan sebagainya" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h2 class="h5 mb-3">Rencana kunjungan</h2>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="tanggal_kunjungan">Tanggal kunjungan</label>
                                        <input id="tanggal_kunjungan" type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}" class="form-control" min="{{ now()->toDateString() }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="id_keperluan">Keperluan</label>
                                        <select id="id_keperluan" name="id_keperluan" class="form-select" required>
                                            <option value="">Pilih keperluan</option>
                                            @foreach($keperluan as $k)
                                                <option value="{{ $k->id_keperluan }}" @selected(old('id_keperluan') == $k->id_keperluan)>{{ $k->nama_keperluan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="tujuan_temui">Orang yang ingin ditemui</label>
                                        <input id="tujuan_temui" name="tujuan_temui" value="{{ old('tujuan_temui') }}" class="form-control" placeholder="Contoh: Bu Sari, wali kelas 3A" required>
                                    </div>
                                </div>
                            </div>

                            <div class="visit-form-note mb-3">Data identitas digunakan untuk keperluan keamanan dan pencatatan kunjungan sekolah.</div>
                            <button class="btn btn-primary w-100" type="submit">Kirim pra-registrasi <span aria-hidden="true">→</span></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
