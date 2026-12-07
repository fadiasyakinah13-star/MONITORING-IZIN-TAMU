<?php
namespace App\Http\Controllers\Satpam;
use App\Http\Controllers\Controller;
use App\Models\{Siswa,Penjemput,Penjemputan,User};
use Illuminate\Http\Request;
class PenjemputanController extends Controller
{
    public function index(Request $r) {
        $siswa=$r->q?Siswa::with('penjemput')->where('nama','like','%'.$r->q.'%')->orWhere('nis','like','%'.$r->q.'%')->get():collect();
        return view('satpam.penjemputan',compact('siswa'));
    }
    public function store(Request $r) {
        $d=$r->validate(['id_siswa'=>'required|exists:siswa,id_siswa','id_penjemput'=>'required|exists:penjemput,id_penjemput','nama'=>'required','nik'=>'required|digits:16','alasan'=>'required|max:255']);
        $penjemput=Penjemput::with('siswa')->findOrFail($d['id_penjemput']);
        if(!$penjemput->aktif || $penjemput->id_siswa!=(int)$d['id_siswa'] || $penjemput->nama!==$d['nama'] || $penjemput->nik!==$d['nik']) return back()->withErrors(['penjemput'=>'Data penjemput tidak cocok dengan daftar resmi atau NIK.']);
        Penjemputan::create(['id_siswa'=>$d['id_siswa'],'id_penjemput'=>$d['id_penjemput'],'id_petugas'=>auth()->id(),'waktu'=>now(),'alasan'=>$d['alasan']]);
        return back()->with('success','Penjemputan berhasil dicatat');
    }
}
