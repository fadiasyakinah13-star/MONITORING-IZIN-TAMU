<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DaftarHitam extends Model
{
    protected $table = 'daftar_hitam';
    protected $primaryKey = 'id_blacklist';
    protected $fillable = ['nik','nama','alasan','tanggal'];
    protected function casts(): array { return ['tanggal'=>'date']; }
    public static function cekNik(string $nik): bool { return static::where('nik', $nik)->exists(); }
}
