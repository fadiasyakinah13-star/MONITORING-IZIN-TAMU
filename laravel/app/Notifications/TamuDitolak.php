<?php
namespace App\Notifications;
use App\Models\Kunjungan;
use Illuminate\Notifications\Notification;
class TamuDitolak extends Notification
{
    public function __construct(public Kunjungan $kunjungan) {}
    public function via(object $notifiable): array { return ['database','mail']; }
    public function toArray(object $notifiable): array { return ['id_kunjungan'=>$this->kunjungan->id_kunjungan,'pesan'=>'Tamu '.$this->kunjungan->tamu->nama.' terdeteksi daftar hitam']; }
}
