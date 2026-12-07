<?php
namespace App\Http\Controllers\Satpam;
use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\LogAudit;
use Illuminate\Http\Request;
class BukuTamuController extends Controller
{
    public function index(Request $request)
    {
        $kunjungan=Kunjungan::with(['tamu','keperluan','izinAkses.zonaAkses'])
            ->when($request->q,fn($q)=>Kunjungan::cariKunjungan($request->q))
            ->hariIni()->latest('waktu_daftar')->paginate(15)->withQueryString();
        return view('satpam.buku-tamu',compact('kunjungan'));
    }
    public function checkIn(Kunjungan $kunjungan)
    {
        abort_unless($kunjungan->status->value==='disetujui',422,'Kunjungan belum disetujui');
        $kunjungan->checkIn();
        LogAudit::create(['id_user'=>auth()->id(),'aksi'=>'Check-in kunjungan '.$kunjungan->no_kunjungan,'waktu'=>now()]);
        return back()->with('success','Check-in berhasil');
    }
    public function checkOut(Kunjungan $kunjungan)
    {
        abort_unless($kunjungan->status->value==='aktif',422,'Kunjungan tidak aktif');
        $kunjungan->checkOut();
        LogAudit::create(['id_user'=>auth()->id(),'aksi'=>'Check-out kunjungan '.$kunjungan->no_kunjungan,'waktu'=>now()]);
        return back()->with('success','Check-out berhasil');
    }
}
