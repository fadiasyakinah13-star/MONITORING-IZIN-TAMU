<?php
namespace App\Console\Commands;
use App\Models\Kunjungan;
use Illuminate\Console\Command;
class KunjunganExpire extends Command
{
    protected $signature = 'kunjungan:expire';
    protected $description = 'Menandai kunjungan disetujui yang tidak check-in sebagai kedaluwarsa';
    public function handle(): int
    {
        Kunjungan::where('status','disetujui')->whereDate('tanggal_kunjungan','<',today())->update(['status'=>'kedaluwarsa']);
        $this->info('Kunjungan kedaluwarsa diperbarui.');
        return self::SUCCESS;
    }
}
