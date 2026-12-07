<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KunjunganExport implements FromCollection, WithHeadings
{
    public function __construct(
        private readonly ?string $dari = null,
        private readonly ?string $sampai = null,
    ) {}

    public function collection(): Collection
    {
        return Kunjungan::with(['tamu', 'keperluan'])
            ->when($this->dari, fn ($query) => $query->whereBetween('tanggal_kunjungan', [
                $this->dari,
                $this->sampai ?? now()->toDateString(),
            ]))
            ->get()
            ->map(static function ($kunjungan): array {
                $waktuMasuk = data_get($kunjungan, 'waktu_masuk');
                $waktuKeluar = data_get($kunjungan, 'waktu_keluar');

                return [
                    data_get($kunjungan, 'no_kunjungan'),
                    data_get($kunjungan, 'tamu.nama'),
                    Carbon::parse(data_get($kunjungan, 'tanggal_kunjungan'))->toDateString(),
                    data_get($kunjungan, 'keperluan.nama_keperluan'),
                    data_get($kunjungan, 'status.value'),
                    $waktuMasuk ? Carbon::parse($waktuMasuk)->format('Y-m-d H:i') : null,
                    $waktuKeluar ? Carbon::parse($waktuKeluar)->format('Y-m-d H:i') : null,
                ];
            });
    }

    public function headings(): array
    {
        return ['Kode Kunjungan', 'Nama Tamu', 'Tanggal', 'Keperluan', 'Status', 'Waktu Masuk', 'Waktu Keluar'];
    }
}
