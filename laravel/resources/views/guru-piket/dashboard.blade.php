@extends('layouts.app')
@section('title', 'Dasbor Guru Piket')
@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <h3>Selamat datang, {{ auth()->user()->nama }}</h3>
            <p class="mb-0">Pantau kunjungan dan permintaan izin yang perlu ditinjau.</p>
        </div>
        @if($ringkasan['menunggu'])
            <a class="btn btn-primary" href="{{ route('guru-piket.izin.index') }}">{{ $ringkasan['menunggu'] }} permintaan menunggu</a>
        @endif
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            'aktif' => ['Tamu di dalam sekolah', 'Sedang aktif'],
            'menunggu' => ['Menunggu izin Anda', 'Perlu keputusan'],
            'melewati' => ['Melewati batas', 'Perlu ditindaklanjuti'],
            'hari_ini' => ['Kunjungan hari ini', 'Semua status'],
        ] as $key => [$label, $note])
            <div class="col-6 col-lg-3">
                <div class="card staff-stat-card">
                    <div class="card-body">
                        <div class="staff-stat-label">{{ $label }}</div>
                        <div class="staff-stat-value">{{ $ringkasan[$key] }}</div>
                        <div class="staff-stat-note">{{ $note }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <section class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <strong>Kunjungan 7 hari terakhir</strong>
                    <small class="text-secondary">Jumlah kunjungan per hari</small>
                </div>
                <div class="card-body">
                    <div style="height: 280px"><canvas id="grafik" aria-label="Grafik jumlah kunjungan tujuh hari terakhir"></canvas></div>
                </div>
            </section>
        </div>
        <div class="col-xl-5">
            <section class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <strong>Perlu keputusan</strong>
                    <a href="{{ route('guru-piket.izin.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($permintaan as $k)
                        <div class="list-group-item px-3 py-3">
                            <div class="d-flex justify-content-between gap-2">
                                <strong class="small">{{ $k->tamu->nama }}</strong>
                                <small class="text-secondary">{{ $k->waktu_daftar?->diffForHumans() }}</small>
                            </div>
                            <div class="small text-secondary mt-1">{{ $k->keperluan->nama_keperluan }} · {{ $k->tujuan_temui }}</div>
                        </div>
                    @empty
                        <div class="staff-empty">Belum ada permintaan izin baru.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        Chart.defaults.font.family = '"Plus Jakarta Sans", Inter, "Segoe UI", sans-serif';
        new Chart(document.getElementById('grafik'), {
            type: 'bar',
            data: {
                labels: @json($grafik->pluck('tanggal')),
                datasets: [{
                    label: 'Kunjungan',
                    data: @json($grafik->pluck('jumlah')),
                    backgroundColor: '#2164df',
                    borderRadius: 6,
                    maxBarThickness: 36
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#edf1f7' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
@endpush
