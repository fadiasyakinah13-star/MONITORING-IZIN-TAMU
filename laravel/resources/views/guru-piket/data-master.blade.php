@extends('layouts.app')

@section('title', 'Data Master')

@section('content')
    <h3>Data Master</h3>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Akun Pengguna</div>
                <div class="card-body">
                    <form method="post" action="{{ route('guru-piket.data-master.user') }}">
                        @csrf
                        <div class="row g-2">
                            <div class="col-6"><input name="nama" class="form-control" placeholder="Nama" required></div>
                            <div class="col-6"><input name="username" class="form-control" placeholder="Username" required></div>
                            <div class="col-6"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
                            <div class="col-6">
                                <select name="role" class="form-select">
                                    <option value="satpam">Satpam</option>
                                    <option value="guru_piket">Guru Piket</option>
                                </select>
                            </div>
                            <div class="col-6"><input name="hari_piket" class="form-control" placeholder="Hari piket"></div>
                            <div class="col-6"><input name="no_hp" class="form-control" placeholder="No HP" required></div>
                        </div>
                        <button class="btn btn-primary mt-2">Tambah Akun</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Siswa</div>
                <div class="card-body">
                    <form method="post" action="{{ route('guru-piket.data-master.siswa') }}">
                        @csrf
                        <div class="row g-2">
                            <div class="col-4"><input name="nis" class="form-control" placeholder="NIS" required></div>
                            <div class="col-4"><input name="nama" class="form-control" placeholder="Nama" required></div>
                            <div class="col-4"><input name="kelas" class="form-control" placeholder="Kelas" required></div>
                            <div class="col-6"><input name="nama_ortu" class="form-control" placeholder="Nama orang tua" required></div>
                            <div class="col-6"><input name="no_hp_ortu" class="form-control" placeholder="No HP" required></div>
                        </div>
                        <button class="btn btn-primary mt-2">Tambah Siswa</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Zona Akses</div>
                <div class="card-body">
                    <form method="post" action="{{ route('guru-piket.data-master.zona') }}">
                        @csrf
                        <input name="nama_zona" class="form-control mb-2" placeholder="Nama zona" required>
                        <textarea name="keterangan" class="form-control mb-2" placeholder="Keterangan"></textarea>
                        <button class="btn btn-primary">Tambah Zona</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Keperluan</div>
                <div class="card-body">
                    <form method="post" action="{{ route('guru-piket.data-master.keperluan') }}">
                        @csrf
                        <input name="nama_keperluan" class="form-control mb-2" placeholder="Nama keperluan" required>
                        <button class="btn btn-primary">Tambah Keperluan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Penjemput Resmi</div>
                <div class="card-body">
                    <form method="post" action="{{ route('guru-piket.data-master.penjemput') }}" class="row g-2 mb-3">
                        @csrf
                        <div class="col-md-3">
                            <select name="id_siswa" class="form-select" required>
                                <option value="">Pilih siswa</option>
                                @foreach($siswa as $s)
                                    <option value="{{ $s->id_siswa }}">{{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3"><input name="nama" class="form-control" placeholder="Nama" required></div>
                        <div class="col-md-3"><input name="nik" class="form-control" placeholder="NIK" required></div>
                        <div class="col-md-2"><input name="hubungan" class="form-control" placeholder="Hubungan" required></div>
                        <div class="col-md-1"><button class="btn btn-primary">Tambah</button></div>
                    </form>

                    @foreach($siswa as $s)
                        @foreach($s->penjemput as $p)
                            <div class="d-flex justify-content-between border-bottom py-1">
                                <span>{{ $s->nama }} - {{ $p->nama }} ({{ $p->aktif ? 'Aktif' : 'Nonaktif' }})</span>
                                <form method="post" action="{{ route('guru-piket.data-master.penjemput.toggle', $p) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary">Ubah Status</button>
                                </form>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Daftar Hitam</div>
                <div class="card-body">
                    <form method="post" action="{{ route('guru-piket.data-master.blacklist') }}" class="row g-2 mb-3">
                        @csrf
                        <div class="col-md-3"><input name="nik" class="form-control" placeholder="NIK" required></div>
                        <div class="col-md-2"><input name="nama" class="form-control" placeholder="Nama" required></div>
                        <div class="col-md-3"><input name="alasan" class="form-control" placeholder="Alasan" required></div>
                        <div class="col-md-2"><input type="date" name="tanggal" class="form-control" required></div>
                        <div class="col-md-2"><button class="btn btn-danger">Tambah</button></div>
                    </form>

                    @foreach($blacklist as $b)
                        <div class="border-bottom py-1">{{ $b->nik }} - {{ $b->nama }}: {{ $b->alasan }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
