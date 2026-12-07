<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $primaryKey = 'id_user';
    public function getRouteKeyName(): string { return 'id_user'; }
    protected $fillable = ['nama', 'username', 'password', 'role', 'hari_piket', 'no_hp'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }
    public function kunjungan() { return $this->hasMany(Kunjungan::class, 'id_petugas', 'id_user'); }
    public function izinAkses() { return $this->hasMany(IzinAkses::class, 'disetujui_oleh', 'id_user'); }
    public function penjemputan() { return $this->hasMany(Penjemputan::class, 'id_petugas', 'id_user'); }
    public function isSatpam(): bool { return $this->role === Role::SATPAM; }
    public function isGuruPiket(): bool { return $this->role === Role::GURU_PIKET; }
}
