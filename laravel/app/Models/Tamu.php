<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';
    protected $primaryKey = 'id_tamu';
    protected $fillable = ['nik', 'nama', 'no_hp', 'instansi', 'foto'];
    public function kunjungan() { return $this->hasMany(Kunjungan::class, 'id_tamu', 'id_tamu'); }
    public function cekBlacklist(): bool { return DaftarHitam::cekNik($this->nik); }
    public function lihatRiwayat() { return $this->kunjungan()->latest('waktu_daftar')->get(); }
}
