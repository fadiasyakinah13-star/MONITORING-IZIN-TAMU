<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class IzinAkses extends Model
{
    protected $table = 'izin_akses';
    protected $primaryKey = 'id_izin';
    protected $fillable = ['id_kunjungan','id_zona','disetujui_oleh','keputusan','alasan','berlaku_sampai'];
    protected function casts(): array { return ['berlaku_sampai'=>'datetime']; }
    public function kunjungan() { return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan'); }
    public function zonaAkses() { return $this->belongsTo(ZonaAkses::class, 'id_zona', 'id_zona'); }
    public function user() { return $this->belongsTo(User::class, 'disetujui_oleh', 'id_user'); }
    public function setujui() { $this->update(['keputusan'=>'disetujui']); }
    public function tolak() { $this->update(['keputusan'=>'ditolak']); }
}
