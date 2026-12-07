<?php
namespace App\Http\Controllers\GuruPiket;
use App\Http\Controllers\Controller;
use App\Models\{User,Siswa,ZonaAkses,Keperluan,DaftarHitam,Penjemput};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class DataMasterController extends Controller
{
    public function index() { return view('guru-piket.data-master',['users'=>User::get(),'siswa'=>Siswa::with('penjemput')->get(),'zona'=>ZonaAkses::get(),'keperluan'=>Keperluan::get(),'blacklist'=>DaftarHitam::get()]); }
    public function storeUser(Request $r) { $d=$r->validate(['nama'=>'required','username'=>'required|unique:users,username','password'=>'required|min:6','role'=>'required|in:satpam,guru_piket','hari_piket'=>'nullable','no_hp'=>'required|max:15']); $d['password']=Hash::make($d['password']); User::create($d); return back()->with('success','Akun ditambahkan'); }
    public function storeSiswa(Request $r) { $d=$r->validate(['nis'=>'required|unique:siswa,nis','nama'=>'required','kelas'=>'required','nama_ortu'=>'required','no_hp_ortu'=>'required']); Siswa::create($d); return back()->with('success','Siswa ditambahkan'); }
    public function storeZona(Request $r) { $d=$r->validate(['nama_zona'=>'required','keterangan'=>'nullable']); ZonaAkses::create($d); return back()->with('success','Zona ditambahkan'); }
    public function storeKeperluan(Request $r) { $d=$r->validate(['nama_keperluan'=>'required']); Keperluan::create($d); return back()->with('success','Keperluan ditambahkan'); }
    public function storeBlacklist(Request $r) { $d=$r->validate(['nik'=>'required|digits:16|unique:daftar_hitam,nik','nama'=>'required','alasan'=>'required','tanggal'=>'required|date']); DaftarHitam::create($d); return back()->with('success','Daftar hitam ditambahkan'); }
    public function penjemputStore(Request $r) { $d=$r->validate(['id_siswa'=>'required|exists:siswa,id_siswa','nama'=>'required','nik'=>'required|digits:16','hubungan'=>'required']); $d['aktif']=true; Penjemput::create($d); return back()->with('success','Penjemput resmi ditambahkan'); }
    public function penjemputToggle(Penjemput $penjemput) { $penjemput->aktif?$penjemput->nonaktifkan():$penjemput->daftarkan(); return back()->with('success','Status penjemput diperbarui'); }
}
