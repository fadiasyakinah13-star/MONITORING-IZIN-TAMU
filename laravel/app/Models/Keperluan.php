<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Keperluan extends Model
{
    protected $table = 'keperluan';
    protected $primaryKey = 'id_keperluan';
    protected $fillable = ['nama_keperluan'];
    public function kunjungan() { return $this->hasMany(Kunjungan::class, 'id_keperluan', 'id_keperluan'); }
}
