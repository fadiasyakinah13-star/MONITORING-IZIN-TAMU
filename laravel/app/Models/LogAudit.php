<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LogAudit extends Model
{
    protected $table = 'log_audit';
    protected $primaryKey = 'id_log';
    protected $fillable = ['id_user','aksi','waktu'];
    protected function casts(): array { return ['waktu'=>'datetime']; }
    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
}
