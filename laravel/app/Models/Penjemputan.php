<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Penjemputan extends Model
{
    protected $table = 'penjemputan';
    protected $primaryKey = 'id_penjemputan';
    protected $fillable = ['id_siswa','id_penjemput','id_petugas','waktu','alasan'];
    protected function casts(): array { return ['waktu'=>'datetime']; }
    public function siswa() { return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa'); }
    public function penjemput() { return $this->belongsTo(Penjemput::class, 'id_penjemput', 'id_penjemput'); }
    public function user() { return $this->belongsTo(User::class, 'id_petugas', 'id_user'); }
    public function verifikasiPenjemput(): bool { return (bool) $this->penjemput?->aktif; }
    public function catat(array $data): static { return static::create($data); }
}
