<?php
namespace App\Http\Controllers\Satpam;
use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
class DashboardController extends Controller
{
    public function __invoke()
    {
        $ringkasan=[
            'aktif'=>Kunjungan::aktif()->count(),
            'menunggu'=>Kunjungan::menungguIzin()->count(),
            'melewati'=>Kunjungan::melewatiBatas()->count(),
            'hari_ini'=>Kunjungan::hariIni()->count(),
        ];
        $aktif=Kunjungan::with(['tamu','keperluan','izinAkses.zonaAkses'])->aktif()->latest('waktu_masuk')->get();
        return view('satpam.dashboard',compact('ringkasan','aktif'));
    }
}
