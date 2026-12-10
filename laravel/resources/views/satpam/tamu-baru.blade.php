@extends('layouts.app')
@section('title', 'Tamu Baru')
@section('content')
    <h3>Daftarkan tamu walk-in</h3>
    <p>NIK akan diperiksa otomatis ke daftar hitam. Setelah disimpan, permintaan izin dikirim ke guru piket.</p>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="card">
                <div class="card-header"><strong>Identitas dan rencana kunjungan</strong></div>
                <div class="card-body">
                    <form id="walk-in-form" method="post" action="{{ route('satpam.tamu-baru.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="nik" class="form-label">NIK (16 digit, sesuai KTP)</label>
                                <input id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" class="form-control" placeholder="Masukkan NIK" required>
                                <div id="blacklist" class="small mt-2" role="status" aria-live="polite"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama lengkap</label>
                                <input id="nama" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Sesuai KTP" required>
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label">No. HP</label>
                                <input id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label for="instansi" class="form-label">Instansi / hubungan</label>
                                <input id="instansi" name="instansi" value="{{ old('instansi') }}" class="form-control" placeholder="Nama instansi atau hubungan" required>
                            </div>
                            <div class="col-md-6">
                                <label for="id_keperluan" class="form-label">Keperluan</label>
                                <select id="id_keperluan" name="id_keperluan" class="form-select" required>
                                    <option value="">Pilih keperluan</option>
                                    @foreach($keperluan as $k)
                                        <option value="{{ $k->id_keperluan }}" @selected(old('id_keperluan') == $k->id_keperluan)>{{ $k->nama_keperluan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="tujuan_temui" class="form-label">Orang yang ingin ditemui</label>
                                <input id="tujuan_temui" name="tujuan_temui" value="{{ old('tujuan_temui') }}" class="form-control" placeholder="Contoh: Bu Sari, wali kelas 3A" required>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-primary" type="submit">Simpan &amp; minta izin</button>
                            <a class="btn btn-outline-secondary" href="{{ route('satpam.dashboard') }}">Batal</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="card mb-3">
                <div class="card-header"><strong>Foto wajah</strong></div>
                <div class="card-body">
                    <div class="camera-placeholder" aria-hidden="true">
                        <span class="camera-placeholder-icon">▣</span>
                        <span>Kamera pos satpam</span>
                    </div>
                    <label class="form-label mt-3" for="foto">Unggah foto tamu (opsional)</label>
                    <input id="foto" type="file" name="foto" accept="image/*" capture="user" class="form-control" form="walk-in-form">
                    <small class="d-block text-secondary mt-2">Pastikan wajah terlihat jelas saat mengambil foto.</small>
                </div>
            </section>
            <div class="alert alert-info mb-0">
                Tamu yang sudah pra-registrasi tidak perlu didaftarkan ulang. Cari kode kunjungannya di <a href="{{ route('satpam.buku-tamu') }}">Buku Tamu Digital</a>.
            </div>
        </div>
    </div>

    <script>
        const nikInput = document.getElementById('nik');
        const blacklistMessage = document.getElementById('blacklist');

        nikInput.addEventListener('input', async () => {
            if (nikInput.value.length !== 16) {
                blacklistMessage.textContent = '';
                blacklistMessage.className = 'small mt-2';
                return;
            }

            blacklistMessage.textContent = 'Memeriksa daftar hitam...';
            blacklistMessage.className = 'small mt-2 text-secondary';

            try {
                const response = await fetch('{{ route('satpam.cek-blacklist') }}?nik=' + encodeURIComponent(nikInput.value), {
                    headers: { Accept: 'application/json' }
                });
                if (!response.ok) throw new Error('Pemeriksaan daftar hitam gagal.');
                const data = await response.json();
                blacklistMessage.textContent = data.blacklisted
                    ? 'DAFTAR HITAM: ' + data.nama + ' — ' + data.alasan
                    : 'Tidak masuk daftar hitam.';
                blacklistMessage.className = 'small mt-2 ' + (data.blacklisted ? 'text-danger fw-semibold' : 'text-success');
            } catch (error) {
                blacklistMessage.textContent = 'Daftar hitam gagal diperiksa. Coba lagi.';
                blacklistMessage.className = 'small mt-2 text-danger';
            }
        });
    </script>
@endsection
