<?php
namespace App\Http\Controllers;
use App\Models\{Tamu,Keperluan,Kunjungan,DaftarHitam,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\PraRegistrasiRequest;
class PublicController extends Controller
{
    public function landing() { return view('public.landing'); }
    public function praRegistrasiForm() { return view('public.pra-registrasi',['keperluan'=>Keperluan::orderBy('nama_keperluan')->get()]); }
    public function praRegistrasi(PraRegistrasiRequest $request)
    {
        $data=$request->validate(['nik'=>'required|digits:16','nama'=>'required|max:100','no_hp'=>'required|max:15','instansi'=>'required|max:100','tanggal_kunjungan'=>'required|date','id_keperluan'=>'required|exists:keperluan,id_keperluan','tujuan_temui'=>'required|max:100']);
        return DB::transaction(function() use ($data) {
            $tamu=Tamu::where('nik',$data['nik'])->first() ?? Tamu::create(collect($data)->only(['nik','nama','no_hp','instansi'])->all());
            $status=DaftarHitam::cekNik($tamu->nik)?'ditolak':'menunggu_izin';
            $date=now()->format('Ymd');
            $count=Kunjungan::whereDate('tanggal_kunjungan',today())->count()+1;
            $kunjungan=Kunjungan::create(['id_tamu'=>$tamu->id_tamu,'id_petugas'=>null,'id_keperluan'=>$data['id_keperluan'],'tujuan_temui'=>$data['tujuan_temui'],'no_kunjungan'=>"TM-$date-".str_pad((string)$count,3,'0',STR_PAD_LEFT),'jenis'=>'pra_registrasi','status'=>$status,'tanggal_kunjungan'=>$data['tanggal_kunjungan'],'waktu_daftar'=>now()]);
            if ($status==='ditolak') {
                foreach (User::where('role','guru_piket')->get() as $guru) $guru->notify(new \App\Notifications\TamuDitolak($kunjungan));
            } else {
                foreach (User::where('role','guru_piket')->where(function($q){$q->whereNull('hari_piket')->orWhere('hari_piket',now()->locale('id')->dayName);})->get() as $guru) $guru->notify(new \App\Notifications\PermintaanIzinBaru($kunjungan));
            }
            return view('public.booking',['kunjungan'=>$kunjungan]);
        });
    }
    public function cekStatusForm() { return view('public.cek-status', ['kunjungan' => null]); }
    public function cekStatus(Request $request)
    {
        $data=$request->validate(['no_kunjungan'=>'required','nik'=>'required|digits:4']);
        $kunjungan=Kunjungan::with(['tamu','keperluan','izinAkses.zonaAkses'])->where('no_kunjungan',$data['no_kunjungan'])->whereHas('tamu',fn($q)=>$q->where('nik','like','%'.$data['nik']))->first();
        return $kunjungan ? view('public.cek-status',['kunjungan'=>$kunjungan]) : back()->withErrors(['no_kunjungan'=>'Kode atau empat digit terakhir NIK tidak cocok']);
    }
}
