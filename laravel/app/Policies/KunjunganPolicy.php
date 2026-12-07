<?php
namespace App\Policies;
use App\Models\{Kunjungan,User};
class KunjunganPolicy
{
    public function approve(User $user, Kunjungan $kunjungan): bool { return $user->isGuruPiket(); }
    public function manageMaster(User $user): bool { return $user->isGuruPiket(); }
}
