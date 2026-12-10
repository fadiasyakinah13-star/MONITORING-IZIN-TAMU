@extends('layouts.app')
@section('title', 'Data Master')
@section('content')
    <h3>Data master &amp; daftar hitam</h3>
    <p>Kelola akun petugas, siswa, zona akses, keperluan kunjungan, penjemput resmi, dan daftar hitam.</p>

    <section class="card">
        <div class="card-body pb-0">
            <ul class="nav nav-tabs flex-nowrap overflow-auto" id="master-tabs" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users-panel" type="button" role="tab" aria-controls="users-panel" aria-selected="true">Akun petugas</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="students-tab" data-bs-toggle="tab" data-bs-target="#students-panel" type="button" role="tab" aria-controls="students-panel" aria-selected="false">Siswa &amp; penjemput</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="zones-tab" data-bs-toggle="tab" data-bs-target="#zones-panel" type="button" role="tab" aria-controls="zones-panel" aria-selected="false">Zona akses</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="purposes-tab" data-bs-toggle="tab" data-bs-target="#purposes-panel" type="button" role="tab" aria-controls="purposes-panel" aria-selected="false">Keperluan</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="blacklist-tab" data-bs-toggle="tab" data-bs-target="#blacklist-panel" type="button" role="tab" aria-controls="blacklist-panel" aria-selected="false">Daftar hitam</button></li>
            </ul>
        </div>

        <div class="tab-content p-3 p-lg-4">
            <div class="tab-pane fade show active" id="users-panel" role="tabpanel" aria-labelledby="users-tab" tabindex="0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div><h5 class="mb-1">Akun &amp; jadwal piket</h5><small class="text-secondary">Kelola akses petugas ke sistem.</small></div>
                </div>
                <div class="card bg-light-subtle mb-4">
                    <div class="card-body">
                        <form method="post" action="{{ route('guru-piket.data-master.user') }}" class="row g-3">
                            @csrf
                            <div class="col-lg-3 col-md-6"><label class="form-label" for="user-name">Nama</label><input id="user-name" name="nama" value="{{ old('nama') }}" class="form-control" required></div>
                            <div class="col-lg-2 col-md-6"><label class="form-label" for="user-username">Username</label><input id="user-username" name="username" value="{{ old('username') }}" class="form-control" required></div>
                            <div class="col-lg-2 col-md-6"><label class="form-label" for="user-password">Password</label><input id="user-password" name="password" type="password" class="form-control" required></div>
                            <div class="col-lg-2 col-md-6">
                                <label class="form-label" for="user-role">Peran</label>
                                <select id="user-role" name="role" class="form-select" required>
                                    <option value="satpam" @selected(old('role') === 'satpam')>Satpam</option>
                                    <option value="guru_piket" @selected(old('role') === 'guru_piket')>Guru piket</option>
                                </select>
                            </div>
                            <div class="col-lg-1 col-md-6"><label class="form-label" for="user-shift">Hari piket</label><input id="user-shift" name="hari_piket" value="{{ old('hari_piket') }}" class="form-control" placeholder="—"></div>
                            <div class="col-lg-2 col-md-6"><label class="form-label" for="user-phone">No. HP</label><input id="user-phone" name="no_hp" value="{{ old('no_hp') }}" class="form-control" required><button class="btn btn-primary w-100 mt-2" type="submit">Tambah akun</button></div>
                        </form>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Hari piket</th><th>No. HP</th></tr></thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr><td><strong>{{ $user->nama }}</strong></td><td>{{ $user->username }}</td><td>{{ $user->role->value === 'guru_piket' ? 'Guru piket' : 'Satpam' }}</td><td>{{ $user->hari_piket ?: '—' }}</td><td>{{ $user->no_hp ?: '—' }}</td></tr>
                            @empty
                                <tr><td colspan="5" class="text-secondary">Belum ada akun petugas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="students-panel" role="tabpanel" aria-labelledby="students-tab" tabindex="0">
                <h5 class="mb-1">Data siswa</h5>
                <small class="text-secondary">Simpan data siswa dan penjemput yang terdaftar.</small>
                <div class="card bg-light-subtle my-3">
                    <div class="card-body">
                        <form method="post" action="{{ route('guru-piket.data-master.siswa') }}" class="row g-3">
                            @csrf
                            <div class="col-lg-2 col-md-4"><label class="form-label" for="student-nis">NIS</label><input id="student-nis" name="nis" value="{{ old('nis') }}" class="form-control" required></div>
                            <div class="col-lg-3 col-md-4"><label class="form-label" for="student-name">Nama lengkap</label><input id="student-name" name="nama" value="{{ old('nama') }}" class="form-control" required></div>
                            <div class="col-lg-2 col-md-4"><label class="form-label" for="student-class">Kelas</label><input id="student-class" name="kelas" value="{{ old('kelas') }}" class="form-control" required></div>
                            <div class="col-lg-2 col-md-6"><label class="form-label" for="parent-name">Nama orang tua</label><input id="parent-name" name="nama_ortu" value="{{ old('nama_ortu') }}" class="form-control" required></div>
                            <div class="col-lg-3 col-md-6"><label class="form-label" for="parent-phone">No. HP orang tua</label><input id="parent-phone" name="no_hp_ortu" value="{{ old('no_hp_ortu') }}" class="form-control" required><button class="btn btn-primary w-100 mt-2" type="submit">Tambah siswa</button></div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table">
                        <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Orang tua</th><th>Penjemput terdaftar</th></tr></thead>
                        <tbody>
                            @forelse($siswa as $s)
                                <tr><td>{{ $s->nis }}</td><td><strong>{{ $s->nama }}</strong></td><td>{{ $s->kelas }}</td><td>{{ $s->nama_ortu }}</td><td>{{ $s->penjemput->count() }}</td></tr>
                            @empty
                                <tr><td colspan="5" class="text-secondary">Belum ada data siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h5 class="mb-1">Penjemput resmi</h5>
                <small class="text-secondary">Hanya penjemput aktif yang dapat dipilih oleh satpam.</small>
                <form method="post" action="{{ route('guru-piket.data-master.penjemput') }}" class="row g-2 align-items-end my-3">
                    @csrf
                    <div class="col-lg-3 col-md-6"><label class="form-label" for="pickup-student">Siswa</label><select id="pickup-student" name="id_siswa" class="form-select" required><option value="">Pilih siswa</option>@foreach($siswa as $s)<option value="{{ $s->id_siswa }}">{{ $s->nama }} · {{ $s->kelas }}</option>@endforeach</select></div>
                    <div class="col-lg-3 col-md-6"><label class="form-label" for="pickup-name">Nama lengkap</label><input id="pickup-name" name="nama" class="form-control" required></div>
                    <div class="col-lg-3 col-md-6"><label class="form-label" for="pickup-nik">NIK</label><input id="pickup-nik" name="nik" inputmode="numeric" maxlength="16" class="form-control" required></div>
                    <div class="col-lg-2 col-md-6"><label class="form-label" for="pickup-relation">Hubungan</label><input id="pickup-relation" name="hubungan" class="form-control" placeholder="Orang tua" required></div>
                    <div class="col-lg-1"><button class="btn btn-primary w-100" type="submit">Tambah</button></div>
                </form>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Siswa</th><th>Penjemput</th><th>Hubungan</th><th>NIK</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @php($hasPickup = false)
                            @foreach($siswa as $s)
                                @foreach($s->penjemput as $p)
                                    @php($hasPickup = true)
                                    <tr>
                                        <td>{{ $s->nama }} · {{ $s->kelas }}</td><td>{{ $p->nama }}</td><td>{{ $p->hubungan }}</td>
                                        <td>{{ substr($p->nik, 0, 4) . '********' . substr($p->nik, -4) }}</td>
                                        <td><span class="badge {{ $p->aktif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                                        <td><form method="post" action="{{ route('guru-piket.data-master.penjemput.toggle', $p) }}">@csrf<button class="btn btn-sm btn-outline-secondary" type="submit">{{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button></form></td>
                                    </tr>
                                @endforeach
                            @endforeach
                            @unless($hasPickup)<tr><td colspan="6" class="text-secondary">Belum ada penjemput resmi terdaftar.</td></tr>@endunless
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="zones-panel" role="tabpanel" aria-labelledby="zones-tab" tabindex="0">
                <h5 class="mb-1">Zona akses</h5>
                <small class="text-secondary">Zona akan dipilih guru piket saat menyetujui kunjungan.</small>
                <form method="post" action="{{ route('guru-piket.data-master.zona') }}" class="row g-2 align-items-end my-3">
                    @csrf
                    <div class="col-md-4"><label class="form-label" for="zone-name">Nama zona</label><input id="zone-name" name="nama_zona" value="{{ old('nama_zona') }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label" for="zone-description">Keterangan</label><input id="zone-description" name="keterangan" value="{{ old('keterangan') }}" class="form-control"></div>
                    <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Tambah zona</button></div>
                </form>
                <div class="table-responsive">
                    <table class="table"><thead><tr><th>Nama zona</th><th>Keterangan</th></tr></thead><tbody>
                        @forelse($zona as $z)<tr><td><strong>{{ $z->nama_zona }}</strong></td><td>{{ $z->keterangan ?: '—' }}</td></tr>@empty<tr><td colspan="2" class="text-secondary">Belum ada zona akses.</td></tr>@endforelse
                    </tbody></table>
                </div>
            </div>

            <div class="tab-pane fade" id="purposes-panel" role="tabpanel" aria-labelledby="purposes-tab" tabindex="0">
                <h5 class="mb-1">Keperluan kunjungan</h5>
                <small class="text-secondary">Pilihan ini tersedia pada formulir pra-registrasi dan tamu walk-in.</small>
                <form method="post" action="{{ route('guru-piket.data-master.keperluan') }}" class="row g-2 align-items-end my-3">
                    @csrf
                    <div class="col-md-9"><label class="form-label" for="purpose-name">Nama keperluan</label><input id="purpose-name" name="nama_keperluan" value="{{ old('nama_keperluan') }}" class="form-control" required></div>
                    <div class="col-md-3"><button class="btn btn-primary w-100" type="submit">Tambah keperluan</button></div>
                </form>
                <div class="table-responsive">
                    <table class="table"><thead><tr><th>Keperluan</th></tr></thead><tbody>
                        @forelse($keperluan as $k)<tr><td>{{ $k->nama_keperluan }}</td></tr>@empty<tr><td class="text-secondary">Belum ada keperluan.</td></tr>@endforelse
                    </tbody></table>
                </div>
            </div>

            <div class="tab-pane fade" id="blacklist-panel" role="tabpanel" aria-labelledby="blacklist-tab" tabindex="0">
                <h5 class="mb-1">Daftar hitam</h5>
                <small class="text-secondary">NIK dalam daftar ini akan ditandai saat pendaftaran tamu.</small>
                <form method="post" action="{{ route('guru-piket.data-master.blacklist') }}" class="row g-2 align-items-end my-3">
                    @csrf
                    <div class="col-lg-3 col-md-6"><label class="form-label" for="blacklist-nik">NIK (16 digit)</label><input id="blacklist-nik" name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" class="form-control" required></div>
                    <div class="col-lg-3 col-md-6"><label class="form-label" for="blacklist-name">Nama</label><input id="blacklist-name" name="nama" value="{{ old('nama') }}" class="form-control" required></div>
                    <div class="col-lg-3 col-md-6"><label class="form-label" for="blacklist-reason">Alasan</label><input id="blacklist-reason" name="alasan" value="{{ old('alasan') }}" class="form-control" required></div>
                    <div class="col-lg-2 col-md-6"><label class="form-label" for="blacklist-date">Tanggal</label><input id="blacklist-date" type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-control" required></div>
                    <div class="col-lg-1"><button class="btn btn-danger w-100" type="submit">Tambah</button></div>
                </form>
                <div class="table-responsive">
                    <table class="table"><thead><tr><th>NIK</th><th>Nama</th><th>Alasan</th><th>Tanggal</th></tr></thead><tbody>
                        @forelse($blacklist as $b)<tr><td>{{ substr($b->nik, 0, 4) . '********' . substr($b->nik, -4) }}</td><td>{{ $b->nama }}</td><td>{{ $b->alasan }}</td><td>{{ \Illuminate\Support\Carbon::parse($b->tanggal)->format('d/m/Y') }}</td></tr>@empty<tr><td colspan="4" class="text-secondary">Daftar hitam masih kosong.</td></tr>@endforelse
                    </tbody></table>
                </div>
            </div>
        </div>
    </section>
@endsection
