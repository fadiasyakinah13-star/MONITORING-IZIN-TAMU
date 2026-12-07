<?php
namespace App\Http\Controllers\Satpam;
use App\Http\Controllers\Controller;
use App\Models\{Tamu,DaftarHitam,Keperluan,Kunjungan,User};
use App\Notifications\PermintaanIzinBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\TamuWalkInRequest;
class TamuWalkInController extends Controller
{
    public function create() { return view('satpam.tamu-baru',['keperluan'=>Keperluan::orderBy('nama_keperluan')->get()]); }
    public function cekBlackList(Request $request) { $nik=$request->string('nik')->toString(); $record=DaftarHitam::where('nik',$nik)->first(); return response()->json(['blacklisted'=> (bool) $record,'nama'=>$record?->nama,'alasan'=>$record?->alasan]); }
    public function store(TamuWalkInRequest $request)
    {
        $data=$request->validate(['nik'=>'required|digits:16','nama'=>'required|max:100','no_hp'=>'required|max:15','instansi'=>'required|max:100','id_keperluan'=>'required|exists:keperluan,id_keperluan','tujuan_temui'=>'required|max:100','foto'=>'nullable|image|max:4096']);
        $tamu=Tamu::where('nik',$data['nik'])->first() ?: Tamu::create(['nik'=>$data['nik'],'nama'=>$data['nama'],'no_hp'=>$data['no_hp'],'instansi'=>$data['instansi']]);
        if ($request->hasFile('foto')) $tamu->update(['foto'=>$request->file('foto')->store('tamu','public')]);
        $status=DaftarHitam::cekNik($tamu->nik)?'ditolak':'menunggu_izin';
        $count=Kunjungan::whereDate('tanggal_kunjungan',today())->count()+1;
        $kunjungan=Kunjungan::create(['id_tamu'=>$tamu->id_tamu,'id_petugas'=>auth()->id(),'id_keperluan'=>$data['id_keperluan'],'tujuan_temui'=>$data['tujuan_temui'],'no_kunjungan'=>'TM-'.now()->format('Ymd').'-'.str_pad((string)$count,3,'0',STR_PAD_LEFT),'jenis'=>'walk_in','status'=>$status,'tanggal_kunjungan'=>today(),'waktu_daftar'=>now()]);
        foreach (User::where('role','guru_piket')->get() as $guru) $guru->notify(new PermintaanIzinBaru($kunjungan));
        return redirect()->route('satpam.buku-tamu')->with('success','Tamu berhasil didaftarkan.');
    }
}
