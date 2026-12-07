<?php
namespace App\Models;
use App\Enums\StatusKunjungan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $primaryKey = 'id_kunjungan';
    public function getRouteKeyName(): string { return 'id_kunjungan'; }
    protected $fillable = ['id_tamu','id_petugas','id_keperluan','tujuan_temui','no_kunjungan','jenis','status','tanggal_kunjungan','waktu_daftar','waktu_masuk','waktu_keluar'];
    protected function casts(): array { return ['status' => StatusKunjungan::class, 'tanggal_kunjungan'=>'date','waktu_daftar'=>'datetime','waktu_masuk'=>'datetime','waktu_keluar'=>'datetime']; }
    public function tamu() { return $this->belongsTo(Tamu::class, 'id_tamu', 'id_tamu'); }
    public function keperluan() { return $this->belongsTo(Keperluan::class, 'id_keperluan', 'id_keperluan'); }
    public function petugas() { return $this->belongsTo(User::class, 'id_petugas', 'id_user'); }
    public function izinAkses() { return $this->hasOne(IzinAkses::class, 'id_kunjungan', 'id_kunjungan'); }
    public function scopeHariIni(Builder $q) { return $q->whereDate('tanggal_kunjungan', today()); }
    public function scopeAktif(Builder $q) { return $q->where('status', 'aktif'); }
    public function scopeMenungguIzin(Builder $q) { return $q->where('status', 'menunggu_izin'); }
    public function scopeMelewatiBatas(Builder $q) { return $q->where('status', 'aktif')->whereHas('izinAkses', fn($z) => $z->where('berlaku_sampai','<',now())); }
    public function checkIn(): void { $this->update(['status'=>'aktif','waktu_masuk'=>now(),'id_petugas'=>auth()->id()]); }
    public function checkOut(): void { $this->update(['status'=>'selesai','waktu_keluar'=>now()]); }
    public static function cariKunjungan(string $q) { return static::with(['tamu','keperluan','izinAkses.zonaAkses'])->whereHas('tamu', fn($t) => $t->where('nama','like',"%$q%")->orWhere('nik','like',"%$q%"))->orWhere('no_kunjungan','like',"%$q%"); }
}
