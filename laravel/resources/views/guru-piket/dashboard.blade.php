@extends('layouts.app')
@section('title','Dasbor Guru Piket')
@section('content')
<h3>Dasbor Guru Piket</h3><div class="row g-3 mb-4">@foreach(['aktif'=>'Tamu Aktif','menunggu'=>'Menunggu Izin','melewati'=>'Melewati Batas','hari_ini'=>'Kunjungan Hari Ini'] as $key=>$label)<div class="col-md-3"><div class="card"><div class="card-body"><div class="text-secondary">{{ $label }}</div><div class="fs-3 fw-bold">{{ $ringkasan[$key] }}</div></div></div></div>@endforeach</div>
<div class="row g-3"><div class="col-md-8"><div class="card"><div class="card-header">Kunjungan 7 Hari</div><div class="card-body"><canvas id="grafik"></canvas></div></div></div><div class="col-md-4"><div class="card"><div class="card-header">Permintaan Terbaru</div><div class="list-group list-group-flush">@foreach($permintaan as $k)<div class="list-group-item"><b>{{ $k->tamu->nama }}</b><br><small>{{ $k->keperluan->nama_keperluan }}</small></div>@endforeach</div></div></div></div>
<script>new Chart(document.getElementById('grafik'),{type:'line',data:{labels:@json($grafik->pluck('tanggal')),datasets:[{label:'Kunjungan',data:@json($grafik->pluck('jumlah')),borderColor:'#0d6efd',tension:.3}]}})</script>
@endsection
