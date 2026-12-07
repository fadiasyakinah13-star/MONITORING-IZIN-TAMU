<?php
namespace App\Observers;
use App\Models\LogAudit;
class AuditObserver
{
    public function updated(object $model): void { $this->log('Mengubah '.$model::class); }
    public function deleted(object $model): void { $this->log('Menghapus '.$model::class); }
    private function log(string $aksi): void
    {
        if(auth()->check()) LogAudit::create(['id_user'=>auth()->id(),'aksi'=>$aksi,'waktu'=>now()]);
    }
}
