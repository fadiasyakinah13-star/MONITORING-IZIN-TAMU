@extends('layouts.app')
@section('title', 'Penjemputan Siswa')
@section('content')
    <h3>Penjemputan siswa</h3>
    <p>Catat siswa yang pulang sebelum waktunya. Cocokkan identitas penjemput dengan KTP.</p>

    <section class="card mb-3">
        <div class="card-body">
            <form method="get" action="{{ route('satpam.penjemputan') }}" class="row g-2 align-items-end">
                <div class="col-md-9">
                    <label class="form-label" for="student-search">Cari siswa</label>
                    <input id="student-search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama atau NIS">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100" type="submit">Cari siswa</button>
                </div>
            </form>
        </div>
    </section>

    @if(request()->filled('q') && $siswa->isEmpty())
        <div class="card"><div class="staff-empty">Siswa tidak ditemukan. Periksa nama atau NIS, lalu coba lagi.</div></div>
    @endif

    @foreach($siswa as $s)
        <section class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>{{ $s->nama }}</strong>
                    <span class="text-secondary">· Kelas {{ $s->kelas }}</span>
                </div>
                <small class="text-secondary">NIS {{ $s->nis }}</small>
            </div>
            <div class="card-body">
                <h6 class="mb-3">Penjemput resmi</h6>
                <div class="table-responsive mb-4">
                    <table class="table">
                        <thead><tr><th>Nama</th><th>Hubungan</th><th>NIK</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($s->penjemput as $p)
                                <tr>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->hubungan }}</td>
                                    <td>{{ substr($p->nik, 0, 4) . '********' . substr($p->nik, -4) }}</td>
                                    <td><span class="badge {{ $p->aktif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-secondary">Belum ada penjemput resmi yang terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h6 class="mb-3">Catat kepulangan lebih awal</h6>
                <form method="post" action="{{ route('satpam.penjemputan.store') }}" class="row g-3">
                    @csrf
                    <input type="hidden" name="id_siswa" value="{{ $s->id_siswa }}">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="pickup-person-{{ $s->id_siswa }}">Penjemput</label>
                        <select id="pickup-person-{{ $s->id_siswa }}" name="id_penjemput" class="form-select pickup-person-select" required>
                            <option value="">Pilih penjemput resmi</option>
                            @foreach($s->penjemput->where('aktif', true) as $p)
                                <option value="{{ $p->id_penjemput }}" data-name="{{ $p->nama }}" @selected(old('id_penjemput') == $p->id_penjemput)>{{ $p->nama }} · {{ $p->hubungan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="pickup-name-{{ $s->id_siswa }}">Nama sesuai KTP</label>
                        <input id="pickup-name-{{ $s->id_siswa }}" name="nama" value="{{ old('nama') }}" class="form-control pickup-name" required>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="pickup-nik-{{ $s->id_siswa }}">NIK penjemput</label>
                        <input id="pickup-nik-{{ $s->id_siswa }}" name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" class="form-control pickup-nik" required>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="pickup-reason-{{ $s->id_siswa }}">Alasan pulang lebih awal</label>
                        <input id="pickup-reason-{{ $s->id_siswa }}" name="alasan" value="{{ old('alasan') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">Catat penjemputan</button>
                    </div>
                </form>
            </div>
        </section>
    @endforeach

    <script>
        document.querySelectorAll('.pickup-person-select').forEach((select) => {
            select.addEventListener('change', () => {
                const person = select.selectedOptions[0];
                const card = select.closest('.card-body');
                if (!person.value) return;
                card.querySelector('.pickup-name').value = person.dataset.name;
            });
        });
    </script>
@endsection
