<?php
namespace App\Notifications;
use App\Models\Kunjungan;
use Illuminate\Notifications\Notification;
class PermintaanIzinBaru extends Notification
{
    public function __construct(public Kunjungan $kunjungan) {}
    public function via(object $notifiable): array { return ['database','mail']; }
    public function toMail(object $notifiable) { return (new \Illuminate\Notifications\Messages\MailMessage)->subject('Permintaan Izin Baru')->line('Tamu '.$this->kunjungan->tamu->nama.' meminta izin kunjungan.')->action('Lihat Permintaan',url('/guru-piket/izin')); }
    public function toArray(object $notifiable): array { return ['id_kunjungan'=>$this->kunjungan->id_kunjungan,'pesan'=>'Permintaan izin baru dari '.$this->kunjungan->tamu->nama]; }
}
