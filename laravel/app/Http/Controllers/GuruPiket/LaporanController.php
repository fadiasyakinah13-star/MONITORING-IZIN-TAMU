<?php
namespace App\Http\Controllers\GuruPiket;
use App\Http\Controllers\Controller;
use App\Models\{Kunjungan,Penjemputan};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\KunjunganExport;
use Maatwebsite\Excel\Facades\Excel;
class LaporanController extends Controller
{
    public function index(Request $r) {
        $periode=$r->string('periode','harian')->toString();
        $start=$r->date('dari') ?? match($periode){'mingguan'=>now()->subWeek(),'bulanan'=>now()->subMonth(),default=>now()};
        $end=$r->date('sampai') ?? now();
        $kunjungan=Kunjungan::with(['tamu','keperluan'])->whereBetween('tanggal_kunjungan',[$start->toDateString(),$end->toDateString()])->get();
        $durasi=$kunjungan->whereNotNull('waktu_masuk')->whereNotNull('waktu_keluar')->avg(fn($k)=>$k->waktu_masuk->diffInMinutes($k->waktu_keluar));
        $penjemputan=Penjemputan::with(['siswa','penjemput','user'])->whereBetween('waktu',[$start->startOfDay(),$end->endOfDay()])->get();
        return view('guru-piket.laporan',compact('kunjungan','penjemputan','durasi','periode','start','end'));
    }
    public function pdf(Request $r) { $requestClone=new Request($r->all()); $controllerResponse=$this->index($requestClone); $html=$controllerResponse->render(); return Pdf::loadHTML($html)->download('laporan-kunjungan.pdf'); }
    public function excel(Request $r) {
        abort_unless(extension_loaded('zip'), 503, 'Ekspor Excel memerlukan ekstensi PHP ZIP. Aktifkan extension=zip di php.ini XAMPP lalu restart Apache.');

        return Excel::download(
            new KunjunganExport($r->query('dari'), $r->query('sampai')),
            'laporan-kunjungan.xlsx',
        );
    }
}
