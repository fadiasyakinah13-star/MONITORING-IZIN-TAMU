<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ZonaAkses extends Model
{
    protected $table = 'zona_akses';
    protected $primaryKey = 'id_zona';
    protected $fillable = ['nama_zona', 'keterangan'];
    public function izinAkses() { return $this->hasMany(IzinAkses::class, 'id_zona', 'id_zona'); }
}
