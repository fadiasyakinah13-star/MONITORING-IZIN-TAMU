@extends('layouts.app')
@section('title', 'Permintaan Izin')
@section('content')
    <h3>Permintaan izin kunjungan</h3>
    <p>Tinjau tujuan kunjungan, pilih zona akses dan durasi sebelum memberikan keputusan.</p>

    @forelse($kunjungan as $k)
        <section class="card mb-3">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="visitor-initials" aria-hidden="true">{{ mb_strtoupper(mb_substr($k->tamu->nama, 0, 1)) }}</span>
                            <div>
                                <h5 class="mb-1">{{ $k->tamu->nama }}</h5>
                                <div class="small text-secondary">{{ $k->no_kunjungan }} · {{ $k->jenis }}</div>
                            </div>
                        </div>
                        <dl class="visitor-details mb-0">
                            <div><dt>NIK</dt><dd>{{ substr($k->tamu->nik, 0, 4) . '********' . substr($k->tamu->nik, -4) }}</dd></div>
                            <div><dt>No. HP</dt><dd>{{ $k->tamu->no_hp }}</dd></div>
                            <div><dt>Instansi</dt><dd>{{ $k->tamu->instansi }}</dd></div>
                            <div><dt>Keperluan</dt><dd>{{ $k->keperluan->nama_keperluan }}</dd></div>
                            <div><dt>Ingin menemui</dt><dd>{{ $k->tujuan_temui }}</dd></div>
                            <div><dt>Tanggal kunjungan</dt><dd>{{ $k->tanggal_kunjungan?->format('d/m/Y') }}</dd></div>
                        </dl>
                    </div>

                    <div class="col-lg-7">
                        <form method="post" action="{{ route('guru-piket.izin.setujui', $k) }}" class="approval-form mb-3">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="zone-{{ $k->id_kunjungan }}">Zona akses</label>
                                    <select id="zone-{{ $k->id_kunjungan }}" name="id_zona" class="form-select" required>
                                        <option value="">Pilih zona</option>
                                        @foreach($zona as $z)
                                            <option value="{{ $z->id_zona }}" @selected(old('id_zona') == $z->id_zona)>{{ $z->nama_zona }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="duration-{{ $k->id_kunjungan }}">Durasi (menit)</label>
                                    <input id="duration-{{ $k->id_kunjungan }}" type="number" name="durasi" class="form-control" value="{{ old('durasi', 60) }}" min="5" max="480" required>
                                </div>
                                <div class="col-12">
                                    <small class="text-secondary">Izin berlaku selama durasi yang ditentukan setelah disetujui.</small>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-success w-100" type="submit">Setujui kunjungan</button>
                                </div>
                            </div>
                        </form>

                        <form method="post" action="{{ route('guru-piket.izin.tolak', $k) }}" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-8">
                                <label class="form-label" for="reason-{{ $k->id_kunjungan }}">Alasan penolakan</label>
                                <textarea id="reason-{{ $k->id_kunjungan }}" name="alasan" class="form-control" placeholder="Wajib diisi jika menolak" required>{{ old('alasan') }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-outline-danger w-100" type="submit">Tolak</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    @empty
        <div class="card"><div class="staff-empty">Tidak ada permintaan izin yang menunggu keputusan.</div></div>
    @endforelse

    {{ $kunjungan->links() }}
@endsection
