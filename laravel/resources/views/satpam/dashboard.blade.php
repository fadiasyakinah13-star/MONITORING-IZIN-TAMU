@extends('layouts.app')
@section('title','Dasbor Satpam')
@section('content')
<h3 class="mb-3">Dasbor Satpam</h3><div class="row g-3 mb-4">@foreach(['aktif'=>'Tamu Aktif','menunggu'=>'Menunggu Izin','melewati'=>'Melewati Batas','hari_ini'=>'Kunjungan Hari Ini'] as $key=>$label)<div class="col-md-3"><div class="card"><div class="card-body"><div class="text-secondary">{{ $label }}</div><div class="fs-3 fw-bold">{{ $ringkasan[$key] }}</div></div></div></div>@endforeach</div>
<div class="card"><div class="card-header">Tamu Aktif</div><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Kode</th><th>Nama</th><th>Keperluan</th><th>Zona</th><th>Masuk</th><th>Status</th></tr></thead><tbody>@foreach($aktif as $k)<tr class="{{ $k->izinAkses && $k->izinAkses->berlaku_sampai && $k->izinAkses->berlaku_sampai->isPast()?'table-danger':'' }}"><td>{{ $k->no_kunjungan }}</td><td>{{ $k->tamu->nama }}</td><td>{{ $k->keperluan->nama_keperluan }}</td><td>{{ $k->izinAkses?->zonaAkses?->nama_zona ?? '-' }}</td><td>{{ $k->waktu_masuk?->format('H:i') }}</td><td><x-status-badge :status="$k->status->value"/></td></tr>@endforeach</tbody></table></div></div>
@endsection
