<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    protected $fillable = ['nis','nama','kelas','nama_ortu','no_hp_ortu'];
    public function penjemput() { return $this->hasMany(Penjemput::class, 'id_siswa', 'id_siswa'); }
    public function penjemputan() { return $this->hasMany(Penjemputan::class, 'id_siswa', 'id_siswa'); }
    public function lihatPenjemput() { return $this->penjemput()->where('aktif', true)->get(); }
    public function riwayatPenjemputan() { return $this->penjemputan()->latest('waktu')->get(); }
}
