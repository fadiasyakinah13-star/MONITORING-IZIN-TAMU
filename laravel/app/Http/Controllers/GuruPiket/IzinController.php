<?php
namespace App\Http\Controllers\GuruPiket;
use App\Http\Controllers\Controller;
use App\Models\{Kunjungan,IzinAkses,ZonaAkses,LogAudit,User};
use Illuminate\Http\Request;
use App\Notifications\PermintaanIzinBaru;
class IzinController extends Controller
{
    public function index() {
        $kunjungan=Kunjungan::with(['tamu','keperluan'])->menungguIzin()->latest()->paginate(15);
        $zona=ZonaAkses::orderBy('nama_zona')->get();
        return view('guru-piket.izin',compact('kunjungan','zona'));
    }
    public function setujui(Request $request,Kunjungan $kunjungan)
    {
        $data=$request->validate(['id_zona'=>'required|exists:zona_akses,id_zona','durasi'=>'required|integer|min:5|max:480']);
        IzinAkses::updateOrCreate(['id_kunjungan'=>$kunjungan->id_kunjungan],['id_zona'=>$data['id_zona'],'disetujui_oleh'=>auth()->id(),'keputusan'=>'disetujui','berlaku_sampai'=>now()->addMinutes((int) $data['durasi'])]);
        $kunjungan->update(['status'=>'disetujui']);
        LogAudit::create(['id_user'=>auth()->id(),'aksi'=>'Menyetujui kunjungan '.$kunjungan->no_kunjungan,'waktu'=>now()]);
        foreach(User::where('role','satpam')->get() as $satpam) $satpam->notify(new PermintaanIzinBaru($kunjungan));
        return back()->with('success','Izin disetujui');
    }
    public function tolak(Request $request,Kunjungan $kunjungan)
    {
        $data=$request->validate(['alasan'=>'required|max:2000']);
        IzinAkses::updateOrCreate(['id_kunjungan'=>$kunjungan->id_kunjungan],['id_zona'=>null,'disetujui_oleh'=>auth()->id(),'keputusan'=>'ditolak','alasan'=>$data['alasan'],'berlaku_sampai'=>null]);
        $kunjungan->update(['status'=>'ditolak']);
        LogAudit::create(['id_user'=>auth()->id(),'aksi'=>'Menolak kunjungan '.$kunjungan->no_kunjungan,'waktu'=>now()]);
        return back()->with('success','Izin ditolak');
    }
}
