<?php
namespace App\Http\Controllers\GuruPiket;
use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    public function __invoke()
    {
        $ringkasan=['aktif'=>Kunjungan::aktif()->count(),'menunggu'=>Kunjungan::menungguIzin()->count(),'melewati'=>Kunjungan::melewatiBatas()->count(),'hari_ini'=>Kunjungan::hariIni()->count()];
        $aktif=Kunjungan::with(['tamu','keperluan','izinAkses.zonaAkses'])->aktif()->latest('waktu_masuk')->get();
        $permintaan=Kunjungan::with(['tamu','keperluan'])->menungguIzin()->latest()->take(10)->get();
        $grafik=collect(range(6,0))->map(fn($n)=>['tanggal'=>now()->subDays($n)->format('d M'),'jumlah'=>Kunjungan::whereDate('tanggal_kunjungan',now()->subDays($n)->toDateString())->count()]);
        return view('guru-piket.dashboard',compact('ringkasan','aktif','permintaan','grafik'));
    }
}
