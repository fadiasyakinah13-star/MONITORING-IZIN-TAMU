<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Keperluan;
use App\Models\ZonaAkses;
use App\Models\Siswa;
use App\Models\Penjemput;
use App\Models\DaftarHitam;
use App\Models\Tamu;
use App\Models\Kunjungan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Enums\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create(['nama'=>'Guru Piket','username'=>'gurupiket','password'=>Hash::make('password'),'role'=>Role::GURU_PIKET,'hari_piket'=>'Senin','no_hp'=>'081200000001']);
        User::create(['nama'=>'Satpam Sekolah','username'=>'satpam','password'=>Hash::make('password'),'role'=>Role::SATPAM,'no_hp'=>'081200000002']);

        foreach (['Konsultasi wali kelas','Penjemputan siswa','Vendor/katering','Dinas pendidikan','Lainnya'] as $nama) Keperluan::create(['nama_keperluan'=>$nama]);
        foreach ([['Ruang Tata Usaha','Lokasi administrasi sekolah'],['Ruang Guru','Lokasi ruang guru'],['Ruang Kelas','Lokasi ruang pembelajaran']] as [$nama,$ket]) ZonaAkses::create(['nama_zona'=>$nama,'keterangan'=>$ket]);

        for ($i=1;$i<=10;$i++) {
            $siswa=Siswa::create(['nis'=>str_pad((string)$i,8,'0',STR_PAD_LEFT),'nama'=>"Siswa $i",'kelas'=>['1A','2B','3A','4C','5B','6A'][($i-1)%6],'nama_ortu'=>"Orang Tua $i",'no_hp_ortu'=>'0812'.str_pad((string)$i,8,'0',STR_PAD_LEFT)]);
            for ($j=1;$j<=($i%3)+1;$j++) Penjemput::create(['id_siswa'=>$siswa->id_siswa,'nama'=>"Penjemput $i-$j",'nik'=>str_pad((string)(7371000000000001+$i*10+$j),16,'0',STR_PAD_LEFT),'hubungan'=>['Ayah','Ibu','Kakak'][$j%3],'aktif'=>true]);
        }

        DaftarHitam::create(['nik'=>'7371000000000001','nama'=>'Tamu Terlarang','alasan'=>'Dilarang masuk sekolah','tanggal'=>now()->toDateString()]);
        DaftarHitam::create(['nik'=>'7371000000000002','nama'=>'Tamu Bermasalah','alasan'=>'Pelanggaran keamanan','tanggal'=>now()->subDay()->toDateString()]);

        $statuses=['menunggu_izin','disetujui','ditolak','aktif','selesai','kedaluwarsa'];
        foreach ($statuses as $index=>$status) {
            $tamu=Tamu::create(['nik'=>str_pad((string)(7372000000000001+$index),16,'0',STR_PAD_LEFT),'nama'=>"Tamu Contoh $index",'no_hp'=>'08130000000'.$index,'instansi'=>'Instansi Contoh']);
            Kunjungan::create([
                'id_tamu'=>$tamu->id_tamu,'id_petugas'=>null,'id_keperluan'=>1,'tujuan_temui'=>'Wali kelas',
                'no_kunjungan'=>'TM-'.now()->format('Ymd').'-'.str_pad((string)($index+1),3,'0',STR_PAD_LEFT),
                'jenis'=>$index%2?'pra_registrasi':'walk_in','status'=>$status,'tanggal_kunjungan'=>now()->toDateString(),
                'waktu_daftar'=>now()->subMinutes(30-$index*3),'waktu_masuk'=>$status==='aktif'||$status==='selesai'?now()->subMinutes(20):null,
                'waktu_keluar'=>$status==='selesai'?now()->subMinutes(5):null,
            ]);
        }
    }
}
