<?php
namespace App\Console\Commands;
use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Console\Command;
class KunjunganCekBatas extends Command
{
    protected $signature = 'kunjungan:cek-batas';
    protected $description = 'Memeriksa kunjungan aktif yang melewati batas izin';
    public function handle(): int
    {
        $kunjungan=Kunjungan::melewatiBatas()->with(['tamu','izinAkses'])->get();
        foreach($kunjungan as $k){
            $cacheKey='batas-izin-'.$k->id_kunjungan;
            if(cache()->has($cacheKey)) continue;
            cache()->put($cacheKey,true,now()->addDay());
            foreach(User::whereIn('role',['satpam','guru_piket'])->get() as $user){
                $user->notify(new \App\Notifications\PermintaanIzinBaru($k));
            }
        }
        $this->info($kunjungan->count().' kunjungan melewati batas diperiksa.');
        return self::SUCCESS;
    }
}
