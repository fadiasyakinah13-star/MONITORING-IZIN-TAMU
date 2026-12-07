<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Penjemput extends Model
{
    protected $table = 'penjemput';
    protected $primaryKey = 'id_penjemput';
    protected $fillable = ['id_siswa','nama','nik','hubungan','aktif'];
    public function getRouteKeyName(): string { return 'id_penjemput'; }
    protected function casts(): array { return ['aktif'=>'boolean']; }
    public function siswa() { return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa'); }
    public function daftarkan() { $this->update(['aktif'=>true]); }
    public function nonaktifkan() { $this->update(['aktif'=>false]); }
}
